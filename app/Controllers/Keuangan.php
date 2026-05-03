<?php
namespace App\Controllers;
use App\Models\PengeluaranModel;

class Keuangan extends BaseController
{
    public function index()
{
    $model = new \App\Models\PengeluaranModel();

    // Ambil data untuk tabel (semua transaksi)
    $data['pengeluaran'] = $model->orderBy('tanggal_beli', 'DESC')->findAll();

    // Ambil data untuk grafik (total per tanggal)
    $db = \Config\Database::connect();
    $query = $db->query("SELECT DATE(tanggal_beli) as tgl, SUM(harga) as total 
                         FROM pengeluaran 
                         GROUP BY DATE(tanggal_beli) 
                         ORDER BY tgl ASC");
    
    $result = $query->getResultArray();

    // Siapkan label (tanggal) dan data (nominal) untuk JavaScript
    $data['chartLabels'] = array_column($result, 'tgl');
    $data['chartData'] = array_column($result, 'total');

    return view('index', $data);
}

    public function simpan()
    {
        $model = new \App\Models\PengeluaranModel();
        
        $model->save([
            'nama_barang' => $this->request->getPost('nama_barang'),
            'harga' => $this->request->getPost('harga')
        ]);

        return redirect()->to('/keuangan');
    }

    public function analisisAI()
{
    $model = new \App\Models\PengeluaranModel();
    $pengeluaran = $model->orderBy('tanggal_beli', 'DESC')->limit(15)->findAll();
    
    if (empty($pengeluaran)) {
        return $this->response->setJSON(['analisis' => "Datanya masih kosong nih, catat pengeluaran dulu ya!"]);
    }

    $apiKey = getenv('GEMINI_API_KEY'); 
    
    // INI DIA KUNCINYA! Nama modelnya: gemini-3-flash-preview
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent?key=" . $apiKey;

    // Prompt sesuai request kamu kemarin
    $prompt = "Analisis data JSON pengeluaran ini: " . json_encode($pengeluaran) . ". 
               Berikan 1 paragraf saran keuangan yang santai, lucu, dan nyeleneh. 
               Kaitkan sarannya dengan keseharianku sebagai mahasiswa Teknik Informatika yang sering coding, tapi juga punya hobi hiking dan workout. 
               Gunakan bahasa Indonesia sehari-hari.";

    $payload = json_encode([
        "contents" => [["parts" => [["text" => $prompt]]]]
    ]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $result = json_decode($response, true);
    curl_close($ch);

    // Ambil hasil teksnya
    $pesan = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;
    
    if (!$pesan && isset($result['error'])) {
        $pesan = "Google API Error: " . $result['error']['message'];
    }

    return $this->response->setJSON(['analisis' => $pesan ?? "AI gagal merespon. Coba lagi ya."]);
}
}