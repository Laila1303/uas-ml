<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;

class PrediksiController extends Controller
{
    public function index()
    {
        return view('prediksi');
    }

    public function proses(Request $request)
    {
        $validated = $request->validate([
            'maskapai' => 'required|string',
            'rute' => 'required|string',
            'waktu_keberangkatan' => 'required|string',
            'hari_keberangkatan' => 'required|string',
            'transit' => 'required|string',
            'kelas' => 'required|string',
            'durasi_jam' => 'required|numeric|min:0.5|max:12',
            'waktu_pemesanan_hari' => 'required|integer|min:1|max:60',
        ]);

        $scriptPath = base_path('python/predict.py');
        $pythonBin = env('PYTHON_BIN', 'python');

        $env = [
            'SystemRoot' => getenv('SystemRoot') ?: 'C:\\Windows',
            'WINDIR' => getenv('WINDIR') ?: 'C:\\Windows',
            'PATH' => getenv('PATH') ?: '',
            'TEMP' => getenv('TEMP') ?: sys_get_temp_dir(),
            'TMP' => getenv('TMP') ?: sys_get_temp_dir(),
            'SYSTEMDRIVE' => getenv('SYSTEMDRIVE') ?: 'C:',
        ];

        $process = new Process(
            [$pythonBin, $scriptPath, json_encode($validated)],
            null,
            $env
        );
        $process->setTimeout(30);
        $process->run();

        if (!$process->isSuccessful()) {
            return back()
                ->withInput()
                ->withErrors(['sistem' => 'Gagal menjalankan prediksi: ' . $process->getErrorOutput()]);
        }

        $hasil = json_decode(trim($process->getOutput()), true);

        if (!$hasil || isset($hasil['error'])) {
            return back()
                ->withInput()
                ->withErrors(['sistem' => $hasil['error'] ?? 'Format output model tidak valid.']);
        }

        return view('prediksi', [
            'input' => $validated,
            'hasil' => $hasil,
        ]);
    }
}
