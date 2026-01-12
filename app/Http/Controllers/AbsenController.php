<?php

namespace App\Http\Controllers;

use App\DataTables\AbsenDataTable;
use App\Models\Presence;
use App\Models\PresenceDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AbsenController extends Controller
{
    public function index($slug, AbsenDataTable $dataTable)
    {
        $presence = Presence::where('slug', $slug)->first();
        return $dataTable->render('pages.absen.index', compact('presence'));
    }
    public function save(Request $request, string $id)
    {   
        $presence = Presence::FindOrFail($id);
        $request->validate([
            'nama'=>'required',
            'jabatan'=>'required',
            'asal_instansi'=>'required',
            'signature'=>'required',
        ]);
        
        $presenceDetail = new PresenceDetail();
        $presenceDetail->presence_id = $presence->id;
        $presenceDetail->nama = $request->nama;
        $presenceDetail->jabatan = $request->jabatan;
        $presenceDetail->asal_instansi = $request->asal_instansi;
        
        
        //basedecode
        $base64_image = $request->signature;
        @list($type, $file_data) = explode(';', $base64_image);
        @list(, $file_data) = explode(',', $file_data);
        
        //generete name file  
        $uniqChar = date('YmdHis'). uniqid();
        $signature = "tanda-tangan{$uniqChar}.png"; 

        //simpan gambar ke publik\
        Storage :: disk('public_uploads')->put($signature, base64_decode($file_data));

        $presenceDetail->tanda_tangan = $signature;
        $presenceDetail->save();

        return redirect()->back();

    }    
}

