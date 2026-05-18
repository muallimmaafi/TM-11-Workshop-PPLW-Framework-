<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AntrianController extends Controller
{
    public function guest()
    {
        return view('antrian.guest');
    }

    public function tiket(Antrian $antrian)
    {
        return view('antrian.tiket', compact('antrian'));
    }

    public function admin()
    {
        return view('antrian.admin');
    }

    public function papan()
    {
        return view('antrian.papan');
    }

    public function daftar(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'poli' => 'nullable|string|max:100',
        ]);

        $antrian = Antrian::create([
            'nomor'  => Antrian::nomorBerikutnya(),
            'nama'   => trim($request->nama),
            'poli'   => $request->poli ?? 'Umum',
            'status' => 'menunggu',
        ]);

        $this->updateCache();

        return response()->json([
            'success'   => true,
            'tiket_url' => route('antrian.tiket', $antrian),
            'nomor'     => $antrian->nomor,
            'nama'      => $antrian->nama,
        ]);
    }

    public function panggil(Request $request)
    {
        $request->validate([
            'ruangan' => 'nullable|integer|min:1',
        ]);

        $antrian = Antrian::menunggu()->first();

        if (! $antrian) {
            return response()->json(['success' => false, 'message' => 'Tidak ada antrian yang menunggu.'], 404);
        }

        $antrian->update([
            'status'       => 'dipanggil',
            'ruangan'      => $request->ruangan ?? 1,
            'dipanggil_at' => now(),
        ]);

        $this->updateCache();

        return response()->json(['success' => true, 'antrian' => $antrian]);
    }

    public function panggilTerlambat(Request $request, Antrian $antrian)
    {
        $request->validate([
            'ruangan' => 'nullable|integer|min:1',
        ]);

        $antrian->update([
            'status'       => 'dipanggil',
            'ruangan'      => $request->ruangan ?? 1,
            'dipanggil_at' => now(),
        ]);

        $this->updateCache();

        return response()->json(['success' => true, 'antrian' => $antrian]);
    }

    public function tandaiTerlambat(Antrian $antrian)
    {
        $antrian->update(['status' => 'terlambat']);
        $this->updateCache();

        return response()->json(['success' => true]);
    }

    public function selesai(Antrian $antrian)
    {
        $antrian->update(['status' => 'selesai']);
        $this->updateCache();

        return response()->json(['success' => true]);
    }

    public function reset()
    {
        Antrian::whereDate('created_at', today())->delete();
        $this->updateCache();

        return response()->json(['success' => true]);
    }

    public function stream(Request $request)
    {
        set_time_limit(0);
        session()->save();

        return response()->stream(function () {
            $lastVersion = -1;

            while (true) {
                $cached  = Cache::get('antrian_state', ['version' => 0, 'data' => null]);
                $version = $cached['version'] ?? 0;

                if ($version !== $lastVersion) {
                    $data        = $this->buildStatePayload();
                    $lastVersion = $version;

                    echo 'event: queue-update' . PHP_EOL;
                    echo 'data: ' . json_encode($data) . PHP_EOL;
                    echo PHP_EOL;

                    ob_flush();
                    flush();
                }

                echo ': keep-alive' . PHP_EOL;
                echo PHP_EOL;
                ob_flush();
                flush();

                if (connection_aborted()) break;

                sleep(1);
            }
        }, 200, [
            'Content-Type'      => 'text/event-stream',
            'Cache-Control'     => 'no-cache',
            'X-Accel-Buffering' => 'no',
            'Connection'        => 'keep-alive',
        ]);
    }

    private function updateCache(): void
    {
        $version = (Cache::get('antrian_state', ['version' => 0])['version'] ?? 0) + 1;

        Cache::put('antrian_state', [
            'version' => $version,
            'data'    => null,
        ], now()->addHours(12));
    }

    private function buildStatePayload(): array
    {
        $dipanggil = Antrian::dipanggil()->first();

        return [
            'menunggu'  => Antrian::menunggu()->get(['id', 'nomor', 'nama', 'poli'])->toArray(),
            'terlambat' => Antrian::terlambat()->get(['id', 'nomor', 'nama', 'poli'])->toArray(),
            'dipanggil' => $dipanggil ? [
                'id'      => $dipanggil->id,
                'nomor'   => $dipanggil->nomor,
                'nama'    => $dipanggil->nama,
                'poli'    => $dipanggil->poli,
                'ruangan' => $dipanggil->ruangan,
            ] : null,
            'stats' => [
                'menunggu'  => Antrian::menunggu()->count(),
                'dipanggil' => Antrian::dipanggil()->count(),
                'terlambat' => Antrian::terlambat()->count(),
                'selesai'   => Antrian::where('status', 'selesai')->whereDate('created_at', today())->count(),
            ],
            'semua'          => Antrian::whereDate('created_at', today())->orderBy('nomor')->get(['id', 'nomor', 'nama', 'poli', 'status', 'created_at'])->toArray(),
            'total_hari_ini' => Antrian::whereDate('created_at', today())->count(),
            'timestamp'      => now()->toISOString(),
        ];
    }
}
