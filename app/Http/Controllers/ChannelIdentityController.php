<?php

namespace App\Http\Controllers;

use App\Models\ChannelIdentity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChannelIdentityController extends Controller
{
    public function index()
    {
        $identities = Auth::user()->channelIdentities()->latest()->get();
        return view('channel-identities.index', compact('identities'));
    }

    public function create()
    {
        return view('channel-identities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'channel_name' => ['required', 'string', 'max:100'],
            'brand_style' => ['nullable', 'string', 'max:200'],
            'preferred_genres' => ['nullable', 'string'],
            'preferred_moods' => ['nullable', 'string'],
            'description_template' => ['nullable', 'string', 'max:3000'],
            'title_format' => ['nullable', 'string', 'max:200'],
        ]);

        if (!empty($validated['preferred_genres'])) {
            $validated['preferred_genres'] = array_map('trim', explode(',', $validated['preferred_genres']));
        }
        if (!empty($validated['preferred_moods'])) {
            $validated['preferred_moods'] = array_map('trim', explode(',', $validated['preferred_moods']));
        }

        $validated['user_id'] = Auth::id();

        ChannelIdentity::create($validated);

        return redirect()->route('channel-identities.index')
            ->with('success', 'Channel identity created!');
    }

    public function edit(ChannelIdentity $channelIdentity)
    {
        $this->authorize('update', $channelIdentity);
        return view('channel-identities.edit', compact('channelIdentity'));
    }

    public function update(Request $request, ChannelIdentity $channelIdentity)
    {
        $this->authorize('update', $channelIdentity);

        $validated = $request->validate([
            'channel_name' => ['required', 'string', 'max:100'],
            'brand_style' => ['nullable', 'string', 'max:200'],
            'preferred_genres' => ['nullable', 'string'],
            'preferred_moods' => ['nullable', 'string'],
            'description_template' => ['nullable', 'string', 'max:3000'],
            'title_format' => ['nullable', 'string', 'max:200'],
        ]);

        if (!empty($validated['preferred_genres'])) {
            $validated['preferred_genres'] = array_map('trim', explode(',', $validated['preferred_genres']));
        }
        if (!empty($validated['preferred_moods'])) {
            $validated['preferred_moods'] = array_map('trim', explode(',', $validated['preferred_moods']));
        }

        $channelIdentity->update($validated);

        return redirect()->route('channel-identities.index')
            ->with('success', 'Channel identity updated!');
    }

    public function destroy(ChannelIdentity $channelIdentity)
    {
        $this->authorize('delete', $channelIdentity);
        $channelIdentity->delete();

        return redirect()->route('channel-identities.index')
            ->with('success', 'Channel identity deleted!');
    }
}
