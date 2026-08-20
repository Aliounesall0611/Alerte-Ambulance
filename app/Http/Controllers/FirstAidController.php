<?php

namespace App\Http\Controllers;

use App\Http\Requests\FirstAidAnswerRequest;
use App\Http\Requests\LinkFirstAidAlertRequest;
use App\Models\Alerte;
use App\Models\FirstAidSession;
use App\Services\FirstAidProtocolService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FirstAidController extends Controller
{
    public function __construct(private FirstAidProtocolService $protocols) {}

    public function index(Request $request): View
    {
        $sessions = FirstAidSession::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(8)
            ->get();

        $activeAlerts = Alerte::query()
            ->where('demandeur_user_id', $request->user()->id)
            ->v2Actives()
            ->latest('date_heure')
            ->get();

        return view('first-aid.index', compact('sessions', 'activeAlerts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $session = FirstAidSession::create([
            'user_id' => $request->user()->id,
            'alerte_id' => Alerte::query()
                ->where('demandeur_user_id', $request->user()->id)
                ->v2Actives()
                ->latest('date_heure')
                ->value('id'),
        ]);

        $this->protocols->start($session);

        return redirect()->route('first-aid.show', $session);
    }

    public function show(Request $request, FirstAidSession $session): View
    {
        Gate::authorize('view', $session);

        return view('first-aid.show', [
            'session' => $session->load('events', 'alerte'),
            'sources' => config('first_aid.sources'),
        ]);
    }

    public function answer(FirstAidAnswerRequest $request, FirstAidSession $session): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $session);
        $this->protocols->answer($session, $request->validated('answer'));

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'redirect' => route('first-aid.show', $session)]);
        }

        return redirect()->route('first-aid.show', $session);
    }

    public function linkAlert(LinkFirstAidAlertRequest $request, FirstAidSession $session): RedirectResponse
    {
        Gate::authorize('update', $session);
        $alerte = Alerte::findOrFail($request->validated('alerte_id'));
        Gate::authorize('view', $alerte);
        $session->update(['alerte_id' => $alerte->id]);

        return back()->with('success', 'L’alerte a été liée à cette conversation.');
    }
}
