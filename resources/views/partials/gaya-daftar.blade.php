<style>
    .atas,.atas *{box-sizing:border-box}
    .atas{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:16px}
    .filter{display:flex;flex-wrap:wrap;gap:8px;flex:1;min-width:260px;max-width:680px}
    .cari{position:relative;flex:1;min-width:220px}
    .cari .ikon{position:absolute;left:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:#888;pointer-events:none}
    .cari input{width:100%;padding:10px 12px 10px 36px;border:1px solid #cfd6df;border-radius:8px;font-size:14px}
    .cari input:focus,.filter select:focus{outline:2px solid #0b5ed7;border-color:#0b5ed7}
    .filter select{width:auto;padding:10px 12px;border:1px solid #cfd6df;border-radius:8px;font-size:14px;background:#fff}
    .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 14px;border-radius:8px;font-size:14px;font-weight:600}
    .btn svg{width:16px;height:16px}
    .btn.kecil{padding:6px 10px;font-size:13px}
    .btn.abu{background:#6c757d}
    .info{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:10px;font-size:14px;color:#555}
    .chip{background:#e7f0ff;color:#0b5ed7;padding:3px 10px;border-radius:999px;font-size:13px;font-weight:600}
    .chip.cari-chip{background:#fff3cd;color:#7a5b00}
    .bungkus{background:#fff;border:1px solid #e1e5ea;border-radius:12px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.05)}
    .gulir{overflow-x:auto}
    table.daftar{margin:0;border:0;min-width:760px}
    table.daftar th{background:#f6f8fb;border:0;border-bottom:1px solid #e1e5ea;color:#4b5563;font-size:12px;
                    text-transform:uppercase;letter-spacing:.04em;padding:12px 14px}
    table.daftar td{border:0;border-bottom:1px solid #eef1f5;padding:12px 14px;vertical-align:middle;font-size:14px}
    table.daftar tbody tr:last-child td{border-bottom:0}
    table.daftar tbody tr:hover{background:#f9fbff}
    .orang{display:flex;align-items:center;gap:12px}
    .avatar{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;
            color:#fff;font-weight:700;font-size:15px;flex:none}
    .nama{font-weight:600}
    .muted{color:#888;font-size:13px}
    .angka{white-space:nowrap}
    .lencana{display:inline-block;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:700;background:#e7f0ff;color:#0b5ed7}
    .lencana.nol{background:#f1f3f5;color:#868e96}
    .aksi{display:flex;gap:6px;flex-wrap:wrap}
    .kosong{text-align:center;padding:48px 16px;color:#6b7280}
    .kosong svg{width:48px;height:48px;color:#c3cad4;margin-bottom:8px}
    .kosong p{margin:6px 0 14px}
    .catatan{font-size:12px;color:#888;margin:10px 2px 0}
</style>
