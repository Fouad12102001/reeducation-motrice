<?php

namespace App\Http\Controllers;

use App\Events\KeyPressedEvent;
use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function statut(Request $request)
    {
        $data = $request->validate([
            'cote' => 'required|in:droite,gauche',
            'type_connexion' => 'required|in:usb,bluetooth',
            'identifiant' => 'nullable|string',
            'statut' => 'required|in:connecte,deconnecte',
        ]);

        $device = Device::updateOrCreate(
            ['cote' => $data['cote'], 'type_connexion' => $data['type_connexion']],
            [
                'identifiant' => $data['identifiant'] ?? null,
                'statut' => $data['statut'],
                'derniere_activite' => now(),
            ]
        );

        return response()->json($device);
    }

    public function keyPress(Request $request)
    {
        $data = $request->validate([
            'main' => 'required|in:droite,gauche',
            'doigt' => 'required|in:pouce,index,majeur,annulaire,auriculaire',
            'timestamp_ms' => 'required|integer',
        ]);

        broadcast(new KeyPressedEvent($data['main'], $data['doigt'], $data['timestamp_ms']));

        return response()->json(['statut' => 'diffuse']);
    }

    public function volume(Request $request)
    {
        $data = $request->validate([
            'cote' => 'required|in:droite,gauche',
            'type_connexion' => 'required|in:usb,bluetooth',
            'volume' => 'required|integer|min:0|max:100',
        ]);

        Device::where('cote', $data['cote'])
            ->where('type_connexion', $data['type_connexion'])
            ->update(['dernier_volume' => $data['volume']]);

        return response()->json(['statut' => 'ok']);
    }

    public function liste()
    {
        return response()->json(Device::all());
    }
}
