/* SIMPUS-Mini - JavaScript native (tanpa library).
 * Isi: menu mobile, toast, modal konfirmasi, validasi form real-time, pencarian live via fetch(). */
(function () {
  "use strict";

  // ===== Menu mobile =====
  function initNavToggle() {
    const tombol = document.getElementById("nav-toggle-btn");
    const nav = document.getElementById("menu-utama");
    if (!tombol || !nav) return;

    tombol.addEventListener("click", function () {
      const buka = nav.classList.toggle("nav-open");
      tombol.setAttribute("aria-expanded", String(buka));
      tombol.setAttribute("aria-label", buka ? "Tutup menu" : "Buka menu");
    });
  }

  // ===== Sidebar desktop: rail ikon yang melebar saat disentuh / diklik =====
  function initSidebar() {
    const header = document.getElementById("sidebar");
    const tombol = document.getElementById("sidebar-toggle");
    if (!header || !tombol) return;

    const desktop = window.matchMedia ? window.matchMedia("(min-width: 1000px)") : { matches: true };
    let disematkan = false; // true = dibuka lewat klik tombol, tetap terbuka walau kursor keluar
    let timerBuka = null;
    let timerTutup = null;

    function atur(buka) {
      header.classList.toggle("terbuka", buka);
      tombol.setAttribute("aria-expanded", String(buka));
      tombol.setAttribute("aria-label", buka ? "Ciutkan sidebar" : "Lebarkan sidebar");
    }

    // klik tombol panah: buka/tutup permanen
    tombol.addEventListener("click", function () {
      disematkan = !disematkan;
      atur(disematkan);
    });

    // klik area kosong rail: lebarkan (berguna di layar sentuh yang tidak punya hover)
    header.addEventListener("click", function (e) {
      if (desktop.matches && !header.classList.contains("terbuka") && !e.target.closest("a, button")) atur(true);
    });

    // sentuh dengan kursor: melebar setelah jeda singkat, menciut lagi saat kursor keluar
    // pakai pointer events + pointerType (bukan media query hover) supaya andal di semua browser;
    // sentuhan jari diabaikan karena tidak punya hover.
    header.addEventListener("pointerenter", function (e) {
      if (!desktop.matches || e.pointerType === "touch") return;
      clearTimeout(timerTutup);
      timerBuka = setTimeout(function () { atur(true); }, 120);
    });
    header.addEventListener("pointerleave", function (e) {
      if (e.pointerType === "touch") return;
      clearTimeout(timerBuka);
      if (disematkan) return;
      timerTutup = setTimeout(function () { atur(false); }, 220);
    });

    // pengguna keyboard: fokus ke menu = melebar
    header.addEventListener("focusin", function () { if (desktop.matches) atur(true); });
    header.addEventListener("focusout", function (e) {
      if (!disematkan && !header.contains(e.relatedTarget)) atur(false);
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && header.classList.contains("terbuka")) {
        disematkan = false;
        atur(false);
      }
    });
    if (desktop.addEventListener) {
      desktop.addEventListener("change", function () { disematkan = false; atur(false); });
    }
  }

  // ===== Notifikasi custom (toast) =====
  function toast(pesan, jenis, durasi) {
    jenis = jenis === "error" ? "error" : "success";
    let wadah = document.getElementById("toast-region");
    if (!wadah) {
      wadah = document.createElement("div");
      wadah.id = "toast-region";
      document.body.appendChild(wadah);
    }

    const el = document.createElement("div");
    el.className = "toast toast-" + jenis;
    el.setAttribute("role", jenis === "error" ? "alert" : "status");

    const teks = document.createElement("p");
    teks.textContent = pesan; // textContent: aman dari XSS

    const tutupBtn = document.createElement("button");
    tutupBtn.type = "button";
    tutupBtn.className = "toast-tutup";
    tutupBtn.setAttribute("aria-label", "Tutup notifikasi");
    tutupBtn.textContent = "\u00d7";

    el.append(teks, tutupBtn);
    wadah.appendChild(el);
    requestAnimationFrame(function () { el.classList.add("tampil"); });

    function tutup() {
      el.classList.remove("tampil");
      setTimeout(function () { el.remove(); }, 250);
    }
    tutupBtn.addEventListener("click", tutup);
    setTimeout(tutup, durasi || 5000);
  }

  // Pesan flash dari PHP (<p class="flash" data-toast>) diubah menjadi toast
  function initFlash() {
    document.querySelectorAll(".flash[data-toast]").forEach(function (el) {
      toast(el.textContent.trim(), el.dataset.toast);
      el.remove();
    });
  }

  // ===== Modal konfirmasi (elemen <dialog> HTML5) =====
  function konfirmasi(opsi) {
    return new Promise(function (selesai) {
      if (typeof HTMLDialogElement === "undefined") {
        selesai(window.confirm(opsi.pesan)); // browser sangat lama
        return;
      }

      const dlg = document.createElement("dialog");
      dlg.className = "modal";
      dlg.setAttribute("aria-labelledby", "modal-judul");
      dlg.setAttribute("aria-describedby", "modal-pesan");

      const judul = document.createElement("h3");
      judul.id = "modal-judul";
      judul.textContent = opsi.judul || "Konfirmasi";

      const pesan = document.createElement("p");
      pesan.id = "modal-pesan";
      pesan.textContent = opsi.pesan;

      const aksi = document.createElement("div");
      aksi.className = "modal-aksi";

      const batal = document.createElement("button");
      batal.type = "button";
      batal.className = "btn btn-ghost";
      batal.textContent = "Batal";

      const ya = document.createElement("button");
      ya.type = "button";
      ya.className = "btn " + (opsi.bahaya ? "btn-danger" : "btn-primary");
      ya.textContent = opsi.tombol || "Ya";

      aksi.append(batal, ya);
      dlg.append(judul, pesan, aksi);

      let hasil = false;
      batal.addEventListener("click", function () { dlg.close(); });
      ya.addEventListener("click", function () { hasil = true; dlg.close(); });
      dlg.addEventListener("click", function (e) { if (e.target === dlg) dlg.close(); }); // klik area gelap
      dlg.addEventListener("close", function () { dlg.remove(); selesai(hasil); });

      document.body.appendChild(dlg);
      dlg.showModal();
      (opsi.bahaya ? batal : ya).focus(); // aksi berbahaya: fokus awal di "Batal"
    });
  }

  // ===== Validasi form real-time =====
  const POLA_ISBN = /^[0-9-]+$/;
  const POLA_TELEPON = /^[0-9+\- ]{8,15}$/;

  function labelField(f) {
    const l = f.id ? document.querySelector('label[for="' + f.id + '"]') : null;
    return l ? l.textContent.replace(/\(opsional\)/i, "").trim() : f.name;
  }

  function tglIndonesia(iso) {
    const b = iso.split("-");
    return b[2] + "/" + b[1] + "/" + b[0];
  }

  // mengembalikan pesan error, atau "" kalau valid
  function cekField(f) {
    const v = f.value.trim();
    const label = labelField(f);

    if (f.required && v === "") {
      return label + (f.tagName === "SELECT" ? " wajib dipilih." : " wajib diisi.");
    }
    if (v === "") return "";

    if (f.minLength > 0 && v.length < f.minLength) return label + " minimal " + f.minLength + " karakter.";
    if (f.maxLength > 0 && v.length > f.maxLength) return label + " maksimal " + f.maxLength + " karakter.";

    if (f.type === "number") {
      if (!/^-?\d+$/.test(v)) return label + " harus berupa bilangan bulat.";
      const n = Number(v);
      if (f.min !== "" && n < Number(f.min)) {
        return f.name === "tahun" ? "Tahun harus di antara " + f.min + "-" + f.max + "." : label + " tidak boleh kurang dari " + f.min + ".";
      }
      if (f.max !== "" && n > Number(f.max)) {
        return f.name === "tahun" ? "Tahun harus di antara " + f.min + "-" + f.max + "." : label + " tidak boleh lebih dari " + f.max + ".";
      }
    }

    if (f.type === "date") {
      if (f.min && v < f.min) return label + " minimal " + tglIndonesia(f.min) + ".";
      if (f.max && v > f.max) return label + " maksimal " + tglIndonesia(f.max) + ".";
    }

    if (f.name === "isbn") {
      if (!POLA_ISBN.test(v)) return "ISBN hanya boleh berisi angka dan tanda hubung (-).";
      const digit = v.replace(/-/g, "").length;
      if (digit !== 10 && digit !== 13) return "ISBN harus terdiri dari 10 atau 13 digit.";
    }

    if (f.name === "telepon" && !POLA_TELEPON.test(v)) {
      return "No. telepon hanya boleh berisi angka, +, - dan spasi (8-15 karakter).";
    }

    return "";
  }

  function hapusError(f) {
    const next = f.nextElementSibling;
    if (next && next.classList.contains("error")) next.remove();
    f.classList.remove("is-invalid");
    f.removeAttribute("aria-invalid");
    f.removeAttribute("aria-describedby");
  }

  function tampilkanError(f, pesan) {
    hapusError(f);
    const span = document.createElement("span");
    span.className = "error";
    span.id = "err-" + (f.id || f.name);
    span.textContent = pesan;
    f.insertAdjacentElement("afterend", span);
    f.classList.add("is-invalid");
    f.setAttribute("aria-invalid", "true");
    f.setAttribute("aria-describedby", span.id);
  }

  function validasiField(f) {
    const pesan = cekField(f);
    if (pesan) {
      tampilkanError(f, pesan);
      f.classList.remove("is-valid");
      return false;
    }
    hapusError(f);
    f.classList.toggle("is-valid", f.value.trim() !== "");
    return true;
  }

  function fieldYangDicek(form) {
    return Array.from(form.elements).filter(function (el) {
      return el.name && !el.disabled && ["INPUT", "SELECT", "TEXTAREA"].includes(el.tagName)
        && !["hidden", "checkbox", "radio", "submit", "button"].includes(el.type);
    });
  }

  function validasiForm(form) {
    let pertama = null;
    fieldYangDicek(form).forEach(function (f) {
      f.dataset.sentuh = "1";
      if (!validasiField(f) && !pertama) pertama = f;
    });
    if (pertama) {
      pertama.focus();
      toast("Periksa kembali isian formulir.", "error");
      return false;
    }
    return true;
  }

  function initValidasi() {
    function fieldDalamForm(e) {
      const f = e.target;
      return f && f.form && f.form.hasAttribute("data-validate") && fieldYangDicek(f.form).includes(f) ? f : null;
    }
    // saat meninggalkan field: validasi pertama kali
    document.addEventListener("focusout", function (e) {
      const f = fieldDalamForm(e);
      if (f) { f.dataset.sentuh = "1"; validasiField(f); }
    });
    // setelah pernah disentuh: validasi tiap ketikan (real-time)
    ["input", "change"].forEach(function (nama) {
      document.addEventListener(nama, function (e) {
        const f = fieldDalamForm(e);
        if (f && f.dataset.sentuh) validasiField(f);
      });
    });
  }

  // ===== Submit form: validasi -> (opsional) modal konfirmasi -> kirim =====
  function initSubmit() {
    document.addEventListener("submit", function (e) {
      const form = e.target;
      if (!(form instanceof HTMLFormElement)) return;

      if (form.hasAttribute("data-validate") && !validasiForm(form)) {
        e.preventDefault();
        return;
      }

      if (form.dataset.konfirmasi) {
        e.preventDefault();
        konfirmasi({
          judul: form.dataset.judul,
          pesan: form.dataset.konfirmasi,
          tombol: form.dataset.tombol,
          bahaya: form.hasAttribute("data-bahaya")
        }).then(function (setuju) {
          if (setuju) form.submit(); // submit() tidak memicu event "submit" lagi
        });
      }
    });
  }

  // ===== Pencarian dinamis tanpa reload (fetch API) =====
  function initLiveSearch() {
    const form = document.querySelector("form[data-live-search]");
    const body = document.getElementById("tabel-body");
    const info = document.getElementById("info-jumlah");
    const pag = document.getElementById("pagination");
    const wadah = document.querySelector("[data-live-target]");
    if (!form || !body || !info || !pag || !wadah) return;

    let timer = null;
    let pengendali = null;

    function bangunUrl(halaman) {
      const p = new URLSearchParams(new FormData(form));
      Array.from(p.keys()).forEach(function (k) { if (p.get(k) === "") p.delete(k); });
      if (halaman > 1) p.set("page", String(halaman));
      p.set("ajax", "1");
      return form.getAttribute("action") + "?" + p.toString();
    }

    async function muat(url) {
      if (pengendali) pengendali.abort(); // batalkan request lama supaya hasil tidak tertukar
      pengendali = new AbortController();
      wadah.classList.add("memuat");
      try {
        const res = await fetch(url, {
          headers: { Accept: "application/json" },
          credentials: "same-origin",
          signal: pengendali.signal
        });
        const tipe = res.headers.get("content-type") || "";
        if (!res.ok || !tipe.includes("json")) {
          // mis. sesi habis -> server mengarahkan ke halaman login
          throw new Error("Respons tidak valid (" + res.status + ")");
        }
        const data = await res.json();
        body.innerHTML = data.rows;
        pag.innerHTML = data.pagination;
        info.textContent = data.info;

        const alamat = new URL(url, window.location.href);
        alamat.searchParams.delete("ajax");
        window.history.replaceState(null, "", alamat.pathname + alamat.search); // URL tetap bisa di-bookmark
      } catch (err) {
        if (err.name === "AbortError") return;
        toast("Gagal memuat data. Muat ulang halaman lalu coba lagi.", "error");
      } finally {
        wadah.classList.remove("memuat");
      }
    }

    form.addEventListener("input", function (e) {
      if (e.target.type !== "search") return;
      clearTimeout(timer);
      timer = setTimeout(function () { muat(bangunUrl(1)); }, 300); // debounce 300ms
    });
    form.addEventListener("change", function (e) {
      if (e.target.tagName === "SELECT") muat(bangunUrl(1));
    });
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      clearTimeout(timer);
      muat(bangunUrl(1));
    });
    pag.addEventListener("click", function (e) {
      const a = e.target.closest("a");
      if (!a) return;
      e.preventDefault();
      muat(a.getAttribute("href") + "&ajax=1");
    });
  }

  // ===== <select> pintar: cari dengan mengetik + urutkan, tanpa reload =====
  // Pemakaian (semua atribut opsional, dipasang pada elemen di luar <select> tujuan):
  //   <input type="search" data-cari-target="id-select">   -> kotak cari (nama / nomor / judul)
  //   <select data-urut-target="id-select">                -> pilihan urutan, value "nama" atau "no"
  //   <small data-cari-info="id-select">                   -> teks jumlah hasil
  // Untuk urutan, tiap <option> tujuan membawa data-nama dan data-no.
  function initSelectPintar() {
    const idTujuan = new Set();
    document.querySelectorAll("[data-urut-target], [data-cari-target]").forEach(function (el) {
      idTujuan.add(el.dataset.urutTarget || el.dataset.cariTarget);
    });

    idTujuan.forEach(function (id) {
      const tujuan = document.getElementById(id);
      if (!tujuan) return;
      const kontrolUrut = document.querySelector('[data-urut-target="' + id + '"]');
      const kotakCari = document.querySelector('[data-cari-target="' + id + '"]');
      const info = document.querySelector('[data-cari-info="' + id + '"]');

      const placeholder = tujuan.options[0]; // opsi pertama ("-- Pilih ... --") selalu di atas
      const semua = Array.from(tujuan.options).slice(1); // daftar lengkap, urutan awal dari PHP

      // Semua kata yang diketik harus ada di teks opsi (tanpa peduli huruf besar/kecil)
      function kataCari() {
        return kotakCari ? kotakCari.value.trim().toLowerCase().split(/\s+/).filter(Boolean) : [];
      }
      function cocok(opsi) {
        const teks = opsi.textContent.toLowerCase();
        return kataCari().every(function (k) { return teks.includes(k); });
      }

      function tampilkan() {
        const terpilih = tujuan.value; // simpan pilihan supaya tidak hilang saat daftar disusun ulang
        const cocokSemua = semua.filter(cocok);
        // pilihan yang sedang aktif tetap ditampilkan walau tidak cocok dengan kata cari
        const hasil = semua.filter(function (o) { return o.value === terpilih || cocokSemua.includes(o); });

        if (kontrolUrut) {
          const kunci = kontrolUrut.value === "no" ? "no" : "nama";
          // numeric: true -> A2 sebelum A10; sensitivity: base -> abaikan huruf besar/kecil
          hasil.sort(function (a, b) {
            return (a.dataset[kunci] || "").localeCompare(b.dataset[kunci] || "", "id", { numeric: true, sensitivity: "base" });
          });
        }

        tujuan.replaceChildren(placeholder, ...hasil);
        tujuan.value = terpilih;

        if (info) {
          info.textContent = kataCari().length ? (cocokSemua.length ? cocokSemua.length + " hasil cocok" : "Tidak ada yang cocok") : "";
        }
      }

      if (kontrolUrut) kontrolUrut.addEventListener("change", tampilkan);

      if (kotakCari) {
        kotakCari.addEventListener("input", tampilkan);
        kotakCari.addEventListener("keydown", function (e) {
          if (e.key === "Enter") {
            e.preventDefault(); // jangan submit form
            const pertama = Array.from(tujuan.options).slice(1).find(cocok);
            if (pertama) {
              tujuan.value = pertama.value;
              tujuan.dispatchEvent(new Event("change", { bubbles: true })); // agar validasi ikut diperbarui
              tampilkan();
            }
          } else if (e.key === "Escape") {
            kotakCari.value = "";
            tampilkan();
          } else if (e.key === "ArrowDown") {
            e.preventDefault();
            tujuan.focus();
          }
        });
      }
    });
  }

  function mulai() {
    initNavToggle();
    initSidebar();
    initFlash();
    initValidasi();
    initSubmit();
    initLiveSearch();
    initSelectPintar();
  }

  // Aman dipanggil kapan pun: kalau DOM sudah siap, langsung jalan; kalau belum, tunggu sekali.
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", mulai, { once: true });
  } else {
    mulai();
  }
})();