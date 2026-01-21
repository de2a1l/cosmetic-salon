<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seans;
use App\Models\Klient;
use App\Models\Kosmetolog;
use Illuminate\Support\Facades\DB;

class SeansController extends Controller
{
    public function index()
    {
        $seansy = Seans::with(['klient', 'kosmetolog'])->latest()->get();

        // Добавляем услуги к каждому сеансу
        foreach($seansy as $seans) {
            $seans->uslugi_list = DB::table('okazannaya_uslugi')
                ->join('uslugi', 'okazannaya_uslugi.id_uslugi', '=', 'uslugi.id')
                ->where('okazannaya_uslugi.id_seansa', $seans->id)
                ->select('uslugi.nazvanie', 'uslugi.stoimost')
                ->get();
        }

        return view('seansy.index', compact('seansy'));
    }

    public function create()
    {
        $klienty = Klient::all();
        $kosmetologi = Kosmetolog::all();
        $uslugi = DB::table('uslugi')->get();
        return view('seans_create', compact('klienty', 'kosmetologi', 'uslugi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_klient' => 'required|exists:klienty,id',
            'id_kosmetolog' => 'required|exists:kosmetologs,id',
            'data_nachala' => 'required|date',
            'data_okonchaniya' => 'required|date'
        ]);

        // ФОРМА → БАЗА: сопоставляем имена полей
        $seansData = [
            'id_klienta' => $request->id_klient,      // ← id_klient → id_klienta
            'id_kosmetologa' => $request->id_kosmetolog, // ← id_kosmetolog → id_kosmetologa
            'data_nachala' => $request->data_nachala,
            'data_okonchaniya' => $request->data_okonchaniya
        ];

        $seans = Seans::create($seansData);

        // Услуги
        if($request->filled('uslugi_id')) {
            foreach($request->uslugi_id as $usluga_id) {
                DB::table('okazannaya_uslugi')->insert([
                    'id_seansa' => $seans->id,
                    'id_uslugi' => $usluga_id
                ]);
            }
        }

        return redirect('/seansy')->with('success', '✅ Сеанс создан!');
    }

    public function edit($id)
    {
        $seans = Seans::findOrFail($id);
        $klienty = Klient::all();
        $kosmetologi = Kosmetolog::all();
        $uslugi = DB::table('uslugi')->get();

        $seansUslugi = DB::table('okazannaya_uslugi')
            ->where('id_seansa', $id)
            ->pluck('id_uslugi')
            ->toArray();

        return view('seans_edit', compact('seans', 'klienty', 'kosmetologi', 'uslugi', 'seansUslugi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_klient' => 'required|exists:klienty,id',
            'id_kosmetolog' => 'required|exists:kosmetologs,id',
            'data_nachala' => 'required|date',
            'data_okonchaniya' => 'required|date'
        ]);

        $seansData = [
            'id_klienta' => $request->id_klient,
            'id_kosmetologa' => $request->id_kosmetolog,
            'data_nachala' => $request->data_nachala,
            'data_okonchaniya' => $request->data_okonchaniya
        ];

        Seans::findOrFail($id)->update($seansData);

        // Услуги (как было)
        DB::table('okazannaya_uslugi')->where('id_seansa', $id)->delete();
        if($request->filled('uslugi_id')) {
            foreach($request->uslugi_id as $usluga_id) {
                DB::table('okazannaya_uslugi')->insert([
                    'id_seansa' => $id,
                    'id_uslugi' => $usluga_id
                ]);
            }
        }

        return redirect('/seansy')->with('success', '✅ Сеанс обновлён!');
    }

    public function destroy($id)
    {
        Seans::findOrFail($id)->delete();
        return redirect('/seansy')->with('success', '✅ Сеанс удалён!');
    }
}
