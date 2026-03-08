<?php

namespace App\Http\Controllers\Tickets;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Ticket;
use App\Models\TicketDetail;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only('search');
        $projectId = $request->project_id;
        $length = $request->length;
        $length = is_numeric($length) ? (int) $length : 10;
        $tickets = Ticket::query()
            ->with('project:id,name')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($projectId ?? null, function ($query, $search) {
                $query->where('project_id', '=', $search);
            })
            ->latest()
            ->paginate($length)
            ->withQueryString();
        return Inertia::render('ticket/Index', [
            'tickets' => $tickets,
            'filters' => $filters,
        ]);
    }

    public function create(Request $request)
    {
        $projectId = $request->project_id;
        $projects = Project::select('id', 'name')->get();
        return Inertia::render('ticket/Create', [
            'projects' => $projects,
            'projectId' => $projectId,
        ]);
    }

    public function store(StoreTicketRequest $request)
    {
        $ticket = Ticket::create($request->validated());
        $detailData = [];

        if ($request->hasFile('attachments') && $request->file('attachments')->isValid()) {
            $file = $request->file('attachments');
            $path = $file->store('ticket_attachments', 'public');
            $detailData['attachments'] = $path;
            $detailData['need_process'] = true;
        } else {
            $detailData = [
                'description' => $request->input('detail_description'),
                'environment' => $request->input('environment'),
                'system_version' => $request->input('system_version'),
            ];
        }

        if (array_filter($detailData)) {
            $ticket->detail()->create(array_merge($detailData, ['ticket_id' => $ticket->id]));
        }

        return redirect()->route('ticket.create')->with('success', 'Ticket cadastrado com sucesso!');
    }

    public function update(StoreTicketRequest $request)
    {
        $ticket = Ticket::findOrFail($request->id);
        $ticket->update($request->validated());
        return redirect()->route('ticket.index')->with('success', 'Ticket atualizado com sucesso!');
    }

    public function destroy(Request $request)
    {
        $ticket = Ticket::findOrFail($request->id);
        $ticket->delete();
        return redirect()->route('ticket.index')->with('success', 'Ticket excluído com sucesso!');
    }
}
