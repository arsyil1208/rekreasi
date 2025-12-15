<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $tickets = Ticket::all();
            $data = [];
            foreach ($tickets as $i => $t) {
                $row = $t->toArray();
                $row['DT_RowIndex'] = $i + 1;
                $row['aksi'] = '<button class="btn btn-sm btn-primary edit" data-id="'. $t->id .'">Edit</button> '
                             . '<button class="btn btn-sm btn-danger delete" data-id="'. $t->id .'">Delete</button>';
                $data[] = $row;
            }
            return response()->json(['data' => $data]);
        }

        return view('ticket.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'tipe_tiket'   => 'required|string|max:50',
            'jumlah'       => 'required|integer|min:1',
            'total_harga'  => 'required|numeric|min:0',
        ]);

        // set user_id dari auth (user yang membeli)
        $data = array_merge($validated, ['user_id' => auth()->id() ?? null]);

        $ticket = Ticket::create($data);

        return response()->json(['success' => 'Pembelian tiket disimpan', 'ticket' => $ticket]);
    }

    public function show($id)
    {
        $ticket = Ticket::find($id);
        if (!$ticket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        // admin dan staff boleh lihat semua, user hanya boleh lihat tiketnya sendiri
        if (! auth()->user()->role || ! in_array(auth()->user()->role, ['admin','staff'])) {
            if ($ticket->user_id !== auth()->id()) {
                abort(403, 'Unauthorized');
            }
        }

        return response()->json($ticket);
    }

    public function update(Request $request, $id)
    {
        // update tiket
        $validated = $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'tipe_tiket'   => 'required|string|max:50',
            'jumlah'       => 'required|integer|min:1',
            'total_harga'  => 'required|numeric|min:0',
        ]);

        $ticket = Ticket::find($id);
        if (!$ticket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        $ticket->update($validated);

        return response()->json(['success' => 'Pembelian tiket diperbarui']);
    }

    public function destroy($id)
    {
        $ticket = Ticket::find($id);
        if (!$ticket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        $ticket->delete();

        return response()->json(['success' => 'Pembelian tiket dihapus']);
    }

    // NEW: endpoint untuk user melihat tiket miliknya (AJAX DataTables)
	public function myTickets(Request $request)
	{
	    if (! $request->ajax()) {
	        return response()->json(['message' => 'Invalid request'], 400);
	    }

	    $tickets = Ticket::where('user_id', auth()->id())->get();
	    $data = [];
	    foreach ($tickets as $i => $t) {
	        $row = $t->toArray();
	        $row['DT_RowIndex'] = $i + 1;
	        // aksi hanya untuk tampil (user tidak bisa edit/hapus dari sini)
	        $row['aksi'] = '';
	        $data[] = $row;
	    }

	    return response()->json(['data' => $data]);
	}
    
    public function trashView()
    {
        return view('ticket.trash');
    }

    public function trashData()
    {
        $data = Ticket::onlyTrashed()->get();
        $output = [];
        foreach ($data as $i => $t) {
            $row = $t->toArray();
            $row['DT_RowIndex'] = $i + 1;
            $output[] = $row;
        }
        return response()->json(['data' => $output]);
    }


    public function restore($id)
    {
        $ticket = Ticket::onlyTrashed()->where('id', $id)->first();

        if (!$ticket) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }

        $ticket->restore();

        return response()->json(['success' => 'Data berhasil direstore']);
    }

    public function deletePermanent($id)
    {
        $ticket = Ticket::onlyTrashed()->where('id', $id)->first();

        if (!$ticket) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }

        $ticket->forceDelete();

        return response()->json(['success' => 'Data berhasil dihapus permanen']);
    }

}
