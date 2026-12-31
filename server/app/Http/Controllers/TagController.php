<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount([\App\Support\Constants::ENUM_LEADS, \App\Support\Constants::ENUM_DEALS])->orderBy('name')->get();
        if (request()->expectsJson()) {
            return response()->json(['tags' => $tags]);
        }
        return view('tags.index', compact('tags'));
    }
    public function store(Request $request)
    {
        $request->validate(['name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_50_e9844b20'], 'color' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_IN_BLUE_GREEN_RED_ORANGE_PURPLE_CYAN_YELLOW_PINK__d52cea75']]);
        $tag = Tag::firstOrCreate(['tenant_id' => auth()->user()->tenant_id, 'name' => $request->name], ['color' => $request->color]);
        if ($request->expectsJson()) {
            return response()->json(['tag' => $tag]);
        }
        return redirect()->route('tags.index')->with('success', __('Tag created.'));
    }
    public function destroy(Tag $tag)
    {
        $tag->delete();
        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('tags.index')->with('success', __('Tag deleted.'));
    }
    /**
     * Attach a tag to a taggable model (lead or deal) via AJAX.
     */
    public function attach(Request $request)
    {
        $request->validate(['tag_id' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], Rule::exists('tags', 'id')->where('tenant_id', auth()->user()->tenant_id)], 'taggable_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_LEAD_DEAL_b6e9cf2e'], 'taggable_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $model = $request->taggable_type === \App\Support\Constants::ENUM_LEAD ? \App\Models\Lead::findOrFail($request->taggable_id) : \App\Models\Deal::findOrFail($request->taggable_id);
        $model->tags()->syncWithoutDetaching([$request->tag_id]);
        return response()->json(['success' => true]);
    }
    /**
     * Detach a tag from a taggable model via AJAX.
     */
    public function detach(Request $request)
    {
        $request->validate(['tag_id' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], Rule::exists('tags', 'id')->where('tenant_id', auth()->user()->tenant_id)], 'taggable_type' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_LEAD_DEAL_b6e9cf2e'], 'taggable_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3']]);
        $model = $request->taggable_type === \App\Support\Constants::ENUM_LEAD ? \App\Models\Lead::findOrFail($request->taggable_id) : \App\Models\Deal::findOrFail($request->taggable_id);
        $model->tags()->detach($request->tag_id);
        return response()->json(['success' => true]);
    }
}
