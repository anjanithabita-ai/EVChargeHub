<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dompet Saya - EVChargeHub</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f4f8f7;color:#1f2937;font-family:Arial,sans-serif}
.wrap{max-width:1000px;margin:38px auto;padding:0 20px}.top{display:flex;justify-content:space-between;align-items:center;gap:15px}
a{color:#087f5b;text-decoration:none;font-weight:bold}.card{background:#fff;border-radius:14px;padding:22px;margin:18px 0;box-shadow:0 4px 16px #0000000c}
.balance{background:linear-gradient(120deg,#075b43,#0b9568);color:#fff}.amount{font-size:32px;font-weight:bold;margin-top:10px}
table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:13px;border-bottom:1px solid #e5e7eb;font-size:14px}
th{color:#64748b}.credit{color:#07804f;font-weight:bold}.debit{color:#b45309;font-weight:bold}
.pill{padding:5px 9px;border-radius:20px;background:#e8f8ef;color:#087f5b;font-size:12px}
.empty{text-align:center;color:#64748b;padding:30px}.topup-form{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}.topup-form input{padding:12px;border:1px solid #cbd5e1;border-radius:8px;min-width:220px;flex:1}.topup-form button{border:0;border-radius:8px;background:#087f5b;color:#fff;padding:12px 20px;font-weight:bold;cursor:pointer}.notice{padding:12px 15px;border-radius:8px;background:#e8f8ef;color:#087f5b;margin:14px 0}.error{padding:12px 15px;border-radius:8px;background:#fff1f2;color:#be123c;margin:14px 0}
@media(max-width:650px){.top{align-items:flex-start;flex-direction:column}.table-wrap{overflow-x:auto}}
</style></head><body><main class="wrap">
<div class="top"><div><h1>👛 Dompet Saya</h1><p>Saldo dan riwayat transaksi EVChargeHub.</p></div><a href="{{ route('user.dashboard') }}">← Kembali ke Dashboard</a></div>
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
@if(session('error'))<div class="error">{{ session('error') }}</div>@endif
@if($errors->any())<div class="error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<section class="card balance"><div>Saldo tersedia</div><div class="amount">Rp {{ number_format((float)$user->saldo,0,',','.') }}</div><small>Saldo minimum Rp100.000 diperlukan sebelum memulai charging.</small></section>
<section class="card"><h2>Top Up Saldo</h2><p>Pilih nominal untuk menambahkan saldo dompet.</p>
<form class="topup-form" method="POST" action="{{ route('user.wallet.topup') }}">@csrf
<select name="amount" required style="padding:12px;border:1px solid #cbd5e1;border-radius:8px;min-width:220px">
<option value="">Pilih nominal top up</option><option value="50000">Rp50.000</option><option value="100000">Rp100.000</option><option value="150000">Rp150.000</option><option value="200000">Rp200.000</option><option value="300000">Rp300.000</option><option value="500000">Rp500.000</option><option value="1000000">Rp1.000.000</option></select>
<button type="submit">Top Up Sekarang</button></form>
<small style="display:block;margin-top:12px;color:#64748b">Mode demonstrasi: tombol ini mensimulasikan pembayaran berhasil. Integrasi payment gateway belum diaktifkan.</small></section>
<section class="card"><h2>Riwayat Transaksi</h2>
@if($transactions->count())
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Jumlah</th></tr></thead><tbody>
@foreach($transactions as $trx)
<tr><td>{{ $trx->created_at?->format('d-m-Y H:i') }}</td><td><span class="pill">{{ $trx->type === 'refund' ? 'Refund' : ($trx->type === 'debit' ? 'Pembayaran' : 'Top up') }}</span></td><td>{{ $trx->description ?? '-' }}</td><td class="{{ $trx->type === 'debit' ? 'debit' : 'credit' }}">{{ $trx->type === 'debit' ? '-' : '+' }}Rp {{ number_format((float)$trx->amount,0,',','.') }}</td></tr>
@endforeach
</tbody></table></div>{{ $transactions->links() }}
@else<div class="empty">Belum ada transaksi saldo.</div>@endif
</section></main></body></html>
