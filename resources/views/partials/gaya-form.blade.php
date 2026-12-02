<style>
    .kartu-form{max-width:640px;background:#fff;border:1px solid #e1e5ea;border-radius:12px;padding:24px;
                box-shadow:0 1px 3px rgba(0,0,0,.05)}
    .kartu-form .kepala{display:flex;align-items:center;gap:12px;margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid #eef1f5}
    .kartu-form .ikon-kepala{width:48px;height:48px;border-radius:50%;background:#0b5ed7;color:#fff;display:flex;
                             align-items:center;justify-content:center;flex:none}
    .kartu-form .ikon-kepala svg{width:24px;height:24px}
    .kartu-form .kepala h3{margin:0;font-size:17px}
    .kartu-form .kepala small{color:#777}
    .kolom{display:grid;gap:16px;grid-template-columns:1fr 1fr}
    .kolom .penuh{grid-column:1 / -1}
    @media (max-width:560px){.kolom{grid-template-columns:1fr}}
    .kartu-form label.judul{display:block;margin:0 0 6px;font-size:14px;font-weight:bold}
    .kartu-form .wajib{color:#dc3545}
    .kartu-form input,.kartu-form select,.kartu-form textarea{width:100%;padding:10px 12px;border:1px solid #cfd6df;border-radius:8px;
                                                              font-size:14px;font-family:inherit;background:#fff}
    .kartu-form input:focus,.kartu-form select:focus,.kartu-form textarea:focus{outline:2px solid #0b5ed7;border-color:#0b5ed7}
    .kartu-form .salah{border-color:#dc3545}
    .kartu-form .petunjuk{font-size:12px;color:#888;margin-top:4px}
    .kartu-form .galat{font-size:12px;color:#dc3545;margin-top:4px}
    .tombol{display:flex;gap:10px;margin-top:22px}
    .tombol .btn{padding:10px 18px;border-radius:8px;font-size:14px;font-weight:600;display:inline-block}
</style>
