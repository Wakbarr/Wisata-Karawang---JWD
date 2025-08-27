/**
 * Form Pemesanan - Interaksi Klien
 *
 * Tanggung jawab:
 * - Menetapkan tanggal minimum (>= hari ini) pada input tanggal
 * - Menghitung total (dewasa 100% + anak 50%), menampilkan & menyimpan ke hidden input
 * - Sanitasi input (KTP hanya angka 16 digit, HP 10–15 digit diawali 0)
 * - Validasi klien sebelum submit (dengan pesan error di bawah field)
 * - Menampilkan modal sukses jika redirect dari proses_pesanan.php menyertakan success & order id
 *
 * Catatan:
 * - Validasi sisi server tetap WAJIB dilakukan saat menerima form.
 * - Script ini tidak bergantung jQuery; hanya DOM API dan Bootstrap 5.
 */

(function () {
  "use strict";

  /**
   * Konversi nilai string menjadi integer aman.
   * @param {string|number} v Nilai input
   * @returns {number} angka valid (NaN -> 0)
   */
  function intSafe(v) {
    const n = parseInt(v, 10);
    return isNaN(n) ? 0 : n;
  }

  /**
   * Format angka ke Rupiah sederhana (Rp. 1.234.567)
   * @param {number|string} angka
   * @returns {string}
   */
  function formatRupiah(angka) {
    const n = intSafe(angka);
    return "Rp. " + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  /**
   * Set atribut min pada input tanggal (>= hari ini).
   * Menghindari pemilihan tanggal lampau.
   */
  function setMinTanggal() {
    const tgl = document.getElementById("tanggal_kunjungan");
    if (!tgl) return;
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const y = today.getFullYear();
    const m = String(today.getMonth() + 1).padStart(2, "0");
    const d = String(today.getDate()).padStart(2, "0");
    tgl.min = `${y}-${m}-${d}`;
  }

  /**
   * Hitung total berdasarkan:
   *   total = (dewasa * harga) + round(anak * harga * 0.5)
   * - Menyimpan ke input hidden "total_bayar_client"
   * - Menampilkan di input readonly "total_tampil"
   * @returns {number} total yang dihitung
   */
  function hitungTotal() {
    const harga = intSafe(document.getElementById("harga_dasar").value);
    const dewasa = intSafe(document.getElementById("pengunjung_dewasa").value);
    const anak = intSafe(document.getElementById("pengunjung_anak").value);
    const total = dewasa * harga + Math.round(anak * (harga * 0.5));
    const totalTampil = document.getElementById("total_tampil");
    const totalClient = document.getElementById("total_bayar_client");
    if (totalTampil) totalTampil.value = formatRupiah(total);
    if (totalClient) totalClient.value = total;
    return total;
  }

  /**
   * Pasang handler untuk tombol "Hitung Total".
   */
  function registerHitungListener() {
    const btn = document.getElementById("btnHitung");
    if (btn) btn.addEventListener("click", hitungTotal);
  }

  /**
   * Sanitasi input numerik (KTP & HP) saat pengguna mengetik.
   * - KTP: hanya angka, maksimal 16 digit
   * - HP:  hanya angka, maksimal 15 digit
   */
  function registerInputSanitizers() {
    const ktp = document.getElementById("nomor_identitas");
    if (ktp) {
      ktp.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 16);
      });
    }
    const hp = document.getElementById("no_hp");
    if (hp) {
      hp.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 15);
      });
    }
  }

  /**
   * Tandai input tidak valid & set pesan error yang terkait.
   * @param {HTMLFormElement} form Elemen form
   * @param {HTMLInputElement} input Elemen input yang salah
   * @param {string} msg Pesan kesalahan
   * @param {{current: HTMLElement|null}} firstRef Referensi input pertama yang gagal untuk autofocus
   * @returns {false} Selalu false (memudahkan chaining boolean)
   */
  function markInvalid(form, input, msg, firstRef) {
    input.classList.add("is-invalid");
    const fb = form.querySelector(`.invalid-feedback[data-error-for="${input.id}"]`);
    if (fb) fb.textContent = msg;
    if (!firstRef.current) firstRef.current = input;
    return false;
  }

  /**
   * Validasi form saat submit:
   * - Pastikan total sudah dihitung
   * - Nama tidak kosong
   * - KTP 16 digit numeric
   * - HP 10–15 digit numeric, diawali 0
   * - Tanggal dipilih dan tidak lampau
   * - Jumlah pengunjung tidak negatif, dan total dewasa+anak >= 1
   */
  function registerFormValidation() {
    const form = document.getElementById("formPemesanan");
    if (!form) return;

    form.addEventListener("submit", function (e) {
      // Rekalkulasi jika total belum ada
      if (intSafe(document.getElementById("total_bayar_client").value) <= 0) {
        hitungTotal();
      }

      // Reset status invalid sebelumnya
      Array.from(form.querySelectorAll(".is-invalid")).forEach((el) =>
        el.classList.remove("is-invalid")
      );

      let valid = true;
      const first = { current: null };

      // Nama
      const nama = document.getElementById("nama_lengkap");
      if (!nama.value.trim()) valid = markInvalid(form, nama, "Nama lengkap wajib diisi.", first);

      // KTP
      const ktp = document.getElementById("nomor_identitas");
      if (!/^[0-9]{16}$/.test(ktp.value))
        valid = markInvalid(form, ktp, "KTP wajib 16 digit angka.", first);

      // HP
      const hp = document.getElementById("no_hp");
      if (!/^0[0-9]{9,14}$/.test(hp.value))
        valid = markInvalid(form, hp, "No HP harus dimulai 0 dan 10–15 digit angka.", first);

      // Tanggal
      const tgl = document.getElementById("tanggal_kunjungan");
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      const tval = tgl.value;
      if (!tval) {
        valid = markInvalid(form, tgl, "Tanggal wajib dipilih.", first);
      } else if (new Date(tval + "T00:00:00") < today) {
        valid = markInvalid(form, tgl, "Tanggal tidak boleh lampau.", first);
      }

      // Pengunjung
      const dew = document.getElementById("pengunjung_dewasa");
      const ank = document.getElementById("pengunjung_anak");
      const dv = intSafe(dew.value), ak = intSafe(ank.value);
      if (dv < 0) valid = markInvalid(form, dew, "Nilai tidak boleh negatif.", first);
      if (ak < 0) valid = markInvalid(form, ank, "Nilai tidak boleh negatif.", first);
      if (dv + ak < 1) {
        if (dv === 0) valid = markInvalid(form, dew, "Minimal harus ada 1 pengunjung.", first);
        if (ak === 0 && dv === 0)
          valid = markInvalid(form, ank, "Minimal harus ada 1 pengunjung.", first);
      }

      // Batalkan submit jika tidak valid
      if (!valid) {
        e.preventDefault();
        if (first.current) first.current.focus();
      }
    });
  }

  /**
   * Tampilkan modal sukses bila atribut data-success=1 & memiliki order id.
   * Mengisi konten ID pesanan & tautan invoice secara dinamis.
   */
  function maybeShowSuccessModal() {
    const body = document.body;
    const isSuccess = body.getAttribute("data-success") === "1";
    const orderId = body.getAttribute("data-order-id") || "";
    const invoiceUrl = body.getAttribute("data-invoice-url") || "#";

    if (!isSuccess || !orderId) return;

    const modalEl = document.getElementById("successModal");
    if (!modalEl || !(window.bootstrap && bootstrap.Modal)) return;

    // Sisipkan konten dinamis
    const orderInfo = document.getElementById("orderInfo");
    const orderIdText = document.getElementById("orderIdText");
    const downloadBtn = document.getElementById("downloadInvoiceBtn");
    if (orderInfo) orderInfo.classList.remove("d-none");
    if (orderIdText) orderIdText.textContent = orderId;
    if (downloadBtn) {
      downloadBtn.href = invoiceUrl;
      downloadBtn.classList.remove("d-none");
    }

    const modal = new bootstrap.Modal(modalEl);
    modal.show();
  }

  // === Inisialisasi saat DOM siap ===
  document.addEventListener("DOMContentLoaded", function () {
    setMinTanggal();
    registerHitungListener();
    registerInputSanitizers();
    registerFormValidation();
    maybeShowSuccessModal();
  });
})();
