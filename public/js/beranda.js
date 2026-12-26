/* JavaScript landing page - sederhana dan tanpa library selain Swiper */
(function () {
    document.querySelectorAll("img").forEach(function (image) {
        image.addEventListener("error", function () {
            image.hidden = true;
        });
    });

    var nav = document.querySelector(".nav");
    var hero = document.querySelector(".hero");
    var menuBtn = document.querySelector("[data-menu]");
    var navLinks = document.getElementById("nav-links");
    var bar = document.querySelector(".progress i");
    var toTop = document.querySelector("[data-top]");
    var reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    // 1. Navbar: bayangan, garis kemajuan baca, tombol kembali ke atas, dan efek parallax hero
    function onScroll() {
        var y = window.scrollY;
        nav.classList.toggle("scrolled", y > 10);
        var max = document.documentElement.scrollHeight - window.innerHeight;
        if (bar)
            bar.style.transform = "scaleX(" + (max > 0 ? y / max : 0) + ")";
        if (toTop) toTop.classList.toggle("show", y > 640);
        if (hero && !reduceMotion && y < 900)
            hero.style.setProperty("--shift", y * 0.12 + "px");
    }
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    if (toTop)
        toTop.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });

    // 2. Menu di layar kecil
    function closeMenu() {
        navLinks.classList.remove("open");
        menuBtn.setAttribute("aria-expanded", "false");
    }
    menuBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        menuBtn.setAttribute(
            "aria-expanded",
            navLinks.classList.toggle("open"),
        );
    });
    navLinks.addEventListener("click", function (e) {
        if (e.target.tagName === "A") closeMenu();
    });
    document.addEventListener("click", function (e) {
        if (!nav.contains(e.target)) closeMenu();
    });
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") closeMenu();
    });

    // 3. Elemen .reveal muncul (fade in) saat masuk layar.
    // Konten baru disembunyikan SETELAH JavaScript berjalan, jadi jika JS gagal konten tetap terlihat.
    var items = document.querySelectorAll(".reveal");
    items.forEach(function (item) {
        if (item.getBoundingClientRect().top < window.innerHeight)
            item.classList.add("show");
    });
    document.documentElement.classList.add("js");
    if ("IntersectionObserver" in window) {
        var reveal = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("show");
                        reveal.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.15 },
        );
        items.forEach(function (item) {
            reveal.observe(item);
        });
    } else {
        items.forEach(function (item) {
            item.classList.add("show");
        });
    }

    // 4. Tandai menu sesuai bagian yang sedang dilihat
    var links = document.querySelectorAll('.nav-links a[href^="#"]');
    if ("IntersectionObserver" in window) {
        var spy = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    if (
                        !document.querySelector(
                            '.nav-links a[href="#' + entry.target.id + '"]',
                        )
                    )
                        return;
                    links.forEach(function (link) {
                        link.classList.toggle(
                            "active",
                            link.getAttribute("href") === "#" + entry.target.id,
                        );
                    });
                });
            },
            { rootMargin: "-45% 0px -50% 0px" },
        );
        document.querySelectorAll("section[id]").forEach(function (s) {
            spy.observe(s);
        });
    }

    // 5. Toast (pesan singkat di bawah layar)
    var toastEl = document.querySelector(".toast");
    var toastTimer;
    function toast(pesan) {
        toastEl.textContent = pesan;
        toastEl.classList.add("show");
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toastEl.classList.remove("show");
        }, 3500);
    }

    // 5b. Hero interaktif: pilih peran, teks dan contoh tampilan berubah.
    // Berganti otomatis tiap 6 detik (berhenti jika pengguna memilih sendiri atau memilih mengurangi gerakan).
    var chips = document.querySelectorAll("[data-hero-role]");
    if (chips.length) {
        var peran = ["siswa", "petugas", "admin"];
        var leads = document.querySelectorAll("[data-hero-lead]");
        var panels = document.querySelectorAll("[data-hero-panel]");
        var judul = document.querySelector("[data-win-title]");
        var rot = document.querySelector(".rot");
        var urut = 0;
        var otomatis = !reduceMotion;

        var pilihPeran = function (nama) {
            urut = peran.indexOf(nama);
            chips.forEach(function (c) {
                var aktif = c.dataset.heroRole === nama;
                c.classList.toggle("on", aktif);
                c.setAttribute("aria-selected", aktif);
            });
            leads.forEach(function (l) {
                l.hidden = l.dataset.heroLead !== nama;
            });
            panels.forEach(function (p) {
                var aktif = p.dataset.heroPanel === nama;
                p.classList.toggle("on", aktif);
                if (aktif) judul.textContent = p.dataset.title;
            });
            // mulai ulang garis waktu
            rot.classList.remove("run");
            void rot.offsetWidth;
            if (otomatis) rot.classList.add("run");
        };

        chips.forEach(function (c) {
            c.addEventListener("click", function () {
                otomatis = false; // pengguna memilih sendiri: hentikan putar otomatis
                pilihPeran(c.dataset.heroRole);
            });
        });
        rot.querySelector("i").addEventListener("animationend", function () {
            if (otomatis) pilihPeran(peran[(urut + 1) % peran.length]);
        });
        // jeda saat kursor berada di area hero interaktif
        [".role-pick", ".hero-ui"].forEach(function (sel) {
            var el = document.querySelector(sel);
            el.addEventListener("mouseenter", function () {
                hero.classList.add("paused");
            });
            el.addEventListener("mouseleave", function () {
                hero.classList.remove("paused");
            });
        });
        if (otomatis) rot.classList.add("run");
    }

    // 6. Tab (dipakai pada bagian Demo)
    document.querySelectorAll("[data-tabs]").forEach(function (box) {
        var tabs = box.querySelectorAll('[role="tab"]');
        var panels = box.querySelectorAll(".tab-panel");
        tabs.forEach(function (tab) {
            tab.addEventListener("click", function () {
                tabs.forEach(function (t) {
                    t.classList.toggle("on", t === tab);
                    t.setAttribute("aria-selected", t === tab);
                });
                panels.forEach(function (p) {
                    var aktif = p.id === "tab-" + tab.dataset.tab;
                    p.hidden = !aktif;
                    p.classList.toggle("on", aktif);
                });
            });
        });
    });

    // 7. Demo form aspirasi: pratinjau berubah saat diisi (simulasi, tidak disimpan)
    var form = document.querySelector("[data-form]");
    if (form) {
        var fields = ["kat", "lok", "ket"];
        var kosong = {
            kat: "Belum dipilih",
            lok: "Belum diisi",
            ket: "Keterangan akan tampil di sini.",
        };
        var counter = form.querySelector("[data-count]");
        var pvBadge = document.querySelector("[data-pv-badge]");
        var setBadge = function (teks) {
            pvBadge.textContent = teks;
            pvBadge.dataset.s = teks;
        };
        var updatePreview = function () {
            fields.forEach(function (name) {
                var nilai = form.elements[name].value.trim();
                var target = document.querySelector('[data-pv="' + name + '"]');
                target.textContent = nilai || kosong[name];
                target.classList.toggle("kosong", !nilai);
            });
            counter.textContent = form.elements.ket.value.length + "/200";
        };
        form.addEventListener("input", function (e) {
            var kotak = e.target.closest(".fld");
            if (kotak && e.target.value.trim()) kotak.classList.remove("bad");
            setBadge("Draf");
            updatePreview();
        });
        form.addEventListener("change", updatePreview);
        form.addEventListener("reset", function () {
            setTimeout(function () {
                form.querySelectorAll(".fld").forEach(function (f) {
                    f.classList.remove("bad");
                });
                setBadge("Draf");
                updatePreview();
            }, 0);
        });
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            var valid = true;
            var pertama = null;
            fields.forEach(function (name) {
                var el = form.elements[name];
                var salah = !el.value.trim();
                el.closest(".fld").classList.toggle("bad", salah);
                if (salah) {
                    valid = false;
                    pertama = pertama || el;
                }
            });
            if (!valid) {
                pertama.focus();
                return;
            }
            setBadge("Terkirim");
            toast(
                "Contoh aspirasi terkirim. Ini hanya simulasi, data tidak disimpan.",
            );
        });
    }

    // 8. Demo petugas dan admin: ubah status, tampilan lain ikut berubah
    document.querySelectorAll("[data-sim]").forEach(function (sim) {
        var buttons = sim.querySelectorAll("[data-set]");
        var badge = sim.querySelector("[data-badge]");
        var feedback = sim.querySelector("[data-feedback]");
        var steps = sim.querySelectorAll(".track li");
        buttons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                var level = Number(btn.dataset.level); // jumlah tahap yang sudah dilalui
                buttons.forEach(function (b) {
                    b.classList.toggle("on", b === btn);
                    b.setAttribute("aria-pressed", b === btn);
                });
                badge.textContent = btn.dataset.set;
                badge.dataset.s = btn.dataset.set;
                feedback.textContent = btn.dataset.fb;
                steps.forEach(function (li, i) {
                    li.classList.toggle("done", i < level);
                    li.classList.toggle(
                        "now",
                        i === level - 1 && level < steps.length,
                    );
                });
            });
        });
        // admin menugaskan petugas
        var pilih = sim.querySelector("[data-assign]");
        var nama = sim.querySelector("[data-assignee]");
        if (pilih && nama) {
            pilih.addEventListener("change", function () {
                nama.textContent = pilih.value;
            });
        }
    });

    // 9. Jendela (dialog): detail aspirasi dan foto diperbesar
    function bukaDialog(dlg) {
        if (typeof dlg.showModal === "function") dlg.showModal();
        else dlg.setAttribute("open", "");
    }
    document.querySelectorAll("dialog.modal").forEach(function (dlg) {
        dlg.addEventListener("click", function (e) {
            // klik di luar kotak atau tombol tutup
            if (e.target === dlg || e.target.closest("[data-close]")) {
                if (dlg.close) dlg.close();
                else dlg.removeAttribute("open");
                if (dlg === dlgFoto) {
                    var image = dlg.querySelector("img");
                    image.removeAttribute("src");
                    image.hidden = true;
                }
            }
        });
    });

    var list = document.querySelector("[data-list]");
    var dlgDetail = document.getElementById("dlg-detail");
    if (list && dlgDetail) {
        list.addEventListener("click", function (e) {
            var tombol = e.target.closest("[data-detail]");
            if (!tombol) return;
            var d = tombol.closest("tr").dataset;
            var isi = {
                kat: d.kat,
                tgl: d.tgl,
                siswa: d.siswa,
                lokasi: d.lokasi,
                petugas: d.petugas,
                ket: d.ket,
                fb: d.fb,
            };
            Object.keys(isi).forEach(function (key) {
                dlgDetail.querySelector('[data-f="' + key + '"]').textContent =
                    isi[key];
            });
            var b = dlgDetail.querySelector("[data-f-badge]");
            b.textContent = d.status;
            b.dataset.s = d.status;
            bukaDialog(dlgDetail);
        });
    }

    var galeri = document.querySelector(".slider");
    var dlgFoto = document.getElementById("dlg-foto");
    if (galeri && dlgFoto) {
        // pakai delegasi klik agar foto duplikat milik Swiper (loop) juga bisa diklik
        galeri.addEventListener("click", function (e) {
            var img = e.target.closest("img");
            if (!img) return;
            var besar = dlgFoto.querySelector("img");
            besar.hidden = false;
            besar.src = img.src;
            besar.alt = img.alt;
            dlgFoto.querySelector(".foto-cap").textContent = img.alt;
            bukaDialog(dlgFoto);
        });
    }

    // 10. Filter daftar aspirasi admin
    if (list) {
        var q = list.querySelector("[data-q]");
        var kat = list.querySelector("[data-kat]");
        var bulan = list.querySelector("[data-bulan]");
        var stat = list.querySelector("[data-stat]");
        var rows = list.querySelectorAll("tbody tr");
        var empty = list.querySelector(".empty");
        var filter = function () {
            var kata = q.value.toLowerCase().trim();
            var tampil = 0;
            rows.forEach(function (row) {
                var cocok =
                    (!kat.value || row.dataset.kat === kat.value) &&
                    (!bulan.value || row.dataset.bulan === bulan.value) &&
                    (!stat.value || row.dataset.status === stat.value) &&
                    (!kata || row.textContent.toLowerCase().indexOf(kata) > -1);
                row.hidden = !cocok;
                if (cocok) tampil++;
            });
            empty.hidden = tampil > 0;
        };
        [q, kat, bulan, stat].forEach(function (el) {
            el.addEventListener("input", filter);
        });
    }

    // 11. FAQ: satu pertanyaan terbuka sekaligus, plus kolom pencarian
    var faqs = document.querySelectorAll(".faq details");
    faqs.forEach(function (item) {
        item.addEventListener("toggle", function () {
            if (!item.open) return;
            faqs.forEach(function (other) {
                if (other !== item) other.open = false;
            });
        });
    });
    var faqQ = document.querySelector("[data-faq-q]");
    var faqEmpty = document.querySelector(".faq-empty");
    if (faqQ) {
        faqQ.addEventListener("input", function () {
            var kata = faqQ.value.toLowerCase().trim();
            var ada = 0;
            faqs.forEach(function (item) {
                var cocok =
                    !kata || item.textContent.toLowerCase().indexOf(kata) > -1;
                item.hidden = !cocok;
                if (cocok) {
                    ada++;
                    if (kata && ada === 1) item.open = true;
                }
            });
            faqEmpty.hidden = ada > 0;
        });
    }

    // 12. Swiper. Hanya berjalan jika file Swiper berhasil dimuat.
    if (typeof Swiper === "undefined") {
        console.warn(
            "Swiper belum dimuat. Pastikan public/vendor/swiper/swiper-bundle.min.js ada.",
        );
        return;
    }

    // 12a. Galeri foto (efek coverflow, geser otomatis tiap 5 detik)
    if (galeri) {
        var jumlah = galeri.querySelectorAll(".swiper-slide").length;
        new Swiper(galeri, {
            effect: "coverflow",
            centeredSlides: true,
            slidesPerView: 1,
            spaceBetween: 18,
            coverflowEffect: {
                rotate: 18,
                stretch: 0,
                depth: 180,
                modifier: 1,
                slideShadows: true,
                scale: 0.88,
            },
            breakpoints: {
                768: { slidesPerView: 1.25, spaceBetween: 20 },
                1100: { slidesPerView: 1.55, spaceBetween: 24 },
            },
            loop: jumlah > 4,
            speed: 800,
            grabCursor: true,
            autoplay:
                jumlah > 1 && !reduceMotion
                    ? {
                          delay: 5000,
                          pauseOnMouseEnter: true,
                          disableOnInteraction: false,
                      }
                    : false,
            pagination: {
                el: galeri.querySelector(".swiper-pagination"),
                clickable: true,
            },
            navigation: {
                nextEl: galeri.querySelector(".swiper-button-next"),
                prevEl: galeri.querySelector(".swiper-button-prev"),
            },
            keyboard: { enabled: true },
            a11y: { enabled: true },
        });
    }

    // 12b. Carousel kategori (geser dengan mouse, sentuhan, atau panah)
    var kategori = document.querySelector(".kategori");
    if (kategori) {
        new Swiper(kategori, {
            grabCursor: true,
            slidesPerView: 1.15,
            spaceBetween: 16,
            breakpoints: {
                600: { slidesPerView: 2.2 },
                900: { slidesPerView: 3 },
                1100: { slidesPerView: 4 },
            },
            navigation: {
                nextEl: document.querySelector(".kat-next"),
                prevEl: document.querySelector(".kat-prev"),
            },
            pagination: {
                el: document.querySelector(".kat-pagination"),
                clickable: true,
            },
            a11y: { enabled: true },
        });
    }
})();
