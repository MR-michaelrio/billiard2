<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Carbon\Carbon;

class MemberController extends Controller
{
    /**
     * Daftar member.
     */
    public function index()
    {
        $members = Member::orderBy('created_at', 'desc')->get();
        return view('member.index', compact('members'));
    }

    /**
     * Form tambah member.
     */
    public function create()
    {
        return view('member.create');
    }

    /**
     * Simpan member baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|string',
            'no_telp'      => 'nullable|string',
            'tanggal_lahir'=> 'nullable|date',
            'alamat'       => 'nullable|string',
            'mulai_member' => 'required|date',
            'durasi'       => 'required|integer|min:1',
        ]);

        do {
            $id_member = 'M' . rand(1, 1000000000);
        } while (Member::where('id_member', $id_member)->exists());

        Member::create([
            'id_member'     => $id_member,
            'nama'          => $request->nama,
            'no_telp'       => $request->no_telp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
            'mulai_member'  => $request->mulai_member,
            'akhir_member'  => Carbon::parse($request->mulai_member)
                                    ->addMonths((int) $request->durasi)
                                    ->toDateString(),
        ]);

        return redirect()->route('member.index')->with('success', 'Member berhasil ditambahkan');
    }

    /**
     * Form edit member.
     */
    public function edit(string $id)
    {
        $Member = Member::findOrFail($id);
        return view('member.edit', compact('Member'));
    }

    /**
     * Perbarui member.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama'         => 'required|string',
            'no_telp'      => 'nullable|string',
            'tanggal_lahir'=> 'nullable|date',
            'alamat'       => 'nullable|string',
            'mulai_member' => 'required|date',
            'durasi'       => 'nullable|integer|min:1',
        ]);

        $member = Member::findOrFail($id);

        $data = [
            'nama'          => $request->nama,
            'no_telp'       => $request->no_telp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
            'mulai_member'  => $request->mulai_member,
        ];

        if ($request->filled('durasi')) {
            $data['akhir_member'] = Carbon::parse($request->mulai_member)
                                        ->addMonths((int) $request->durasi)
                                        ->toDateString();
        }

        $member->update($data);

        return redirect()->route('member.index')->with('success', 'Member berhasil diperbarui');
    }

    /**
     * Hapus member.
     */
    public function destroy(string $id)
    {
        Member::where('id_member', $id)->delete();
        return redirect()->route('member.index')->with('success', 'Member berhasil dihapus');
    }
}
