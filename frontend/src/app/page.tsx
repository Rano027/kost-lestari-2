"use client";

import { useEffect, useState } from "react";

const heroImages = [
  "/images/tampakdepan.jpeg",
  "/images/tampakparkir.jpeg",
  "/images/tampakparkir2.jpeg",
];

const facilities = [
  {
    icon: "📶",
    title: "WiFi",
    description:
      "Koneksi internet untuk mendukung aktivitas belajar dan bekerja.",
  },
  {
    icon: "🛏️",
    title: "Kamar Nyaman",
    description:
      "Tempat tinggal yang nyaman untuk kebutuhan sehari-hari.",
  },
  {
    icon: "📍",
    title: "Lokasi Strategis",
    description:
      "Berada di kawasan Lohbener yang mudah diakses.",
  },
  {
    icon: "🔒",
    title: "Lingkungan Aman",
    description:
      "Lingkungan kost yang mendukung kenyamanan penghuni.",
  },
];

type Room = {
  id: number;
  room_number: string;
  name: string;
  description: string | null;
  price: number | string | null;
  status: string;
  facilities: string | null;
  image: string | null;
};

type RoomsResponse = {
  success: boolean;
  message: string;
  data: Room[];
};

export default function Home() {
  const [currentHero, setCurrentHero] = useState(0);
  const [roomSearch, setRoomSearch] = useState("");
  const [roomStatus, setRoomStatus] = useState("");

  const [rooms, setRooms] = useState<Room[]>([]);
  const [loadingRooms, setLoadingRooms] = useState(true);
  const [roomError, setRoomError] = useState("");

  // HERO SLIDER
  useEffect(() => {
    const timer = setInterval(() => {
      setCurrentHero((current) => (current + 1) % heroImages.length);
    }, 4000);

    return () => clearInterval(timer);
  }, []);

  // AMBIL DATA KAMAR DARI API LARAVEL
  useEffect(() => {
    const fetchRooms = async () => {
      try {
        setLoadingRooms(true);
        setRoomError("");

        const apiUrl = process.env.NEXT_PUBLIC_API_URL;

        if (!apiUrl) {
          throw new Error("URL API belum dikonfigurasi.");
        }

        const response = await fetch(`${apiUrl}/rooms`);

        if (!response.ok) {
          throw new Error("Gagal mengambil data kamar.");
        }

        const result: RoomsResponse = await response.json();

        if (!result.success) {
          throw new Error(result.message || "Gagal mengambil data kamar.");
        }

        setRooms(result.data || []);
      } catch (error) {
        console.error("Error mengambil data kamar:", error);
        setRoomError(
          "Data kamar gagal dimuat. Silakan coba kembali."
        );
      } finally {
        setLoadingRooms(false);
      }
    };

    fetchRooms();
  }, []);

  // FILTER PENCARIAN KAMAR
  const filteredRooms = rooms.filter((room) => {
    const keyword = roomSearch.toLowerCase();

    const matchesSearch =
      room.room_number.toLowerCase().includes(keyword) ||
      room.name.toLowerCase().includes(keyword);

    const matchesStatus =
      roomStatus === "" || room.status === roomStatus;

    return matchesSearch && matchesStatus;
  });

  return (
    <>
      {/* NAVBAR */}
      <nav className="navbar">
        <div className="container nav-content">
          <a href="#home" className="logo">
            Lestari<span>Kost</span>
          </a>

          <div className="nav-menu">
            <a href="#home">Beranda</a>
            <a href="#rooms">Kamar</a>
            <a href="#facilities">Fasilitas</a>
            <a href="#about">Tentang</a>
            <a href="#location">Lokasi</a>

            <a href="/complaints" className="nav-button">
              <img
                src="/images/customerservice.png"
                alt=""
                className="nav-button-icon"
              />
              <span>Pengaduan</span>
            </a>

            <a href="/booking/check" className="nav-button">
              Cek Kode Booking
            </a>
          </div>
        </div>
      </nav>

      {/* HERO */}
      <section className="hero" id="home">
        <div className="container hero-content">
          <div>
            <span className="hero-label">
              Kost Nyaman di Lohbener, Indramayu
            </span>

            <h1>
              Temukan tempat tinggal yang{" "}
              <span>nyaman untukmu.</span>
            </h1>

            <p className="hero-text">
              Lestari Kost menyediakan tempat tinggal yang nyaman, aman,
              dan strategis bagi mahasiswa maupun pekerja di sekitar
              Lohbener dan Indramayu.
            </p>

            <div className="hero-buttons">
              <a href="#rooms" className="btn-primary">
                Lihat Kamar
              </a>

              <a href="#location" className="btn-secondary">
                Lihat Lokasi
              </a>
            </div>
          </div>

          <div className="hero-image">
            <div className="hero-slider">
              {heroImages.map((image, index) => (
                <img
                  key={image}
                  src={image}
                  alt={`Foto Lestari Kost ${index + 1}`}
                  className={`hero-slide ${
                    currentHero === index ? "active" : ""
                  }`}
                />
              ))}
            </div>

            <div className="hero-card">
              <strong>Lestari Kost 2</strong>
              <small>Jl. Simpang Lohbener, Indramayu</small>
            </div>
          </div>
        </div>
      </section>

      {/* SEARCH */}
      <section className="search-wrapper">
        <div className="container">
          <div className="search-box">
            <h3>Cari kamar yang sesuai</h3>

            <form
              className="search-form"
              onSubmit={(event) => {
                event.preventDefault();
                document.getElementById("rooms")?.scrollIntoView({
                  behavior: "smooth",
                });
              }}
            >
              <input
                type="text"
                placeholder="Cari nomor atau nama kamar..."
                value={roomSearch}
                onChange={(event) => setRoomSearch(event.target.value)}
              />

              <select
                value={roomStatus}
                onChange={(event) => setRoomStatus(event.target.value)}
              >
                <option value="">Semua status</option>
                <option value="available">Tersedia</option>
              </select>

              <button type="submit">Cari Kamar</button>
            </form>
          </div>
        </div>
      </section>

      {/* ROOMS */}
      <section className="section" id="rooms">
        <div className="container">
          <div className="section-header">
            <h2>Kamar Tersedia</h2>
            <p>Pilih kamar yang sesuai dengan kebutuhanmu.</p>
          </div>

          <div className="room-grid">
            {loadingRooms ? (
              <div
                style={{
                  gridColumn: "1 / -1",
                  textAlign: "center",
                  padding: "50px",
                }}
              >
                <p>Memuat data kamar...</p>
              </div>
            ) : roomError ? (
              <div
                style={{
                  gridColumn: "1 / -1",
                  textAlign: "center",
                  padding: "50px",
                }}
              >
                <p>{roomError}</p>
              </div>
            ) : filteredRooms.length === 0 ? (
              <div
                style={{
                  gridColumn: "1 / -1",
                  textAlign: "center",
                  padding: "50px",
                }}
              >
                <p>Tidak ada kamar yang ditemukan.</p>
              </div>
            ) : (
              filteredRooms.map((room) => (
                <div
                  key={room.id}
                  className="room-card"
                  style={{
                    background: "#fff",
                    borderRadius: "16px",
                    overflow: "hidden",
                    border: "1px solid #e2e8f0",
                  }}
                >
                  <img
                    src={
                      room.image || "/images/fotokamar.jpeg"
                    }
                    alt={room.name}
                    style={{
                      width: "100%",
                      height: "200px",
                      objectFit: "cover",
                    }}
                  />

                  <div style={{ padding: "20px" }}>
                    <h3>{room.name}</h3>

                    <p
                      style={{
                        color: "#64748b",
                        margin: "8px 0",
                      }}
                    >
                      {room.description ||
                        "Informasi kamar belum tersedia."}
                    </p>

                    <p
                      style={{
                        fontWeight: "bold",
                        margin: "10px 0",
                      }}
                    >
                      {room.price !== null && room.price !== ""
                        ? `Rp ${Number(room.price).toLocaleString("id-ID")}`
                        : "Harga belum tersedia"}
                    </p>

                    <span
                      style={{
                        display: "inline-block",
                        padding: "6px 12px",
                        borderRadius: "20px",
                        background: "#dcfce7",
                        color: "#166534",
                        fontSize: "13px",
                      }}
                    >
                      Tersedia
                    </span>
                  </div>
                </div>
              ))
            )}
          </div>
        </div>
      </section>

      {/* FACILITIES */}
      <section className="section" id="facilities">
        <div className="container">
          <div className="section-header">
            <h2>Fasilitas Kost</h2>
            <p>Fasilitas yang mendukung kenyamanan penghuni.</p>
          </div>

          <div className="feature-grid">
            {facilities.map((facility) => (
              <div className="feature-card" key={facility.title}>
                <div className="feature-icon">{facility.icon}</div>
                <h3>{facility.title}</h3>
                <p>{facility.description}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ABOUT */}
      <section className="section about" id="about">
        <div className="container about-content">
          <div className="about-box">
            <div className="about-slider">
              {heroImages.map((image, index) => (
                <img
                  key={image}
                  src={image}
                  alt={`Lingkungan Lestari Kost ${index + 1}`}
                  className={`about-slide ${
                    currentHero === index ? "active" : ""
                  }`}
                />
              ))}
            </div>
          </div>

          <div className="about-text">
            <h2>Tentang Lestari Kost</h2>

            <p>
              Lestari Kost merupakan tempat tinggal yang berada di
              kawasan Lohbener, Indramayu dan ditujukan untuk mahasiswa
              maupun masyarakat yang membutuhkan tempat tinggal.
            </p>

            <p>
              Website ini dikembangkan untuk memudahkan calon penyewa
              dalam mendapatkan informasi kamar dan mengajukan booking
              secara lebih praktis.
            </p>

            <a href="#rooms" className="btn-primary">
              Lihat Kamar
            </a>
          </div>
        </div>
      </section>

      {/* LOCATION */}
      <section className="section" id="location">
        <div className="container">
          <div className="section-header">
            <h2>Lokasi Kami</h2>
            <p>Temukan lokasi Lestari Kost dengan mudah.</p>
          </div>

          <div className="location-content">
            <div className="location-info">
              <h3>Lestari Kost 2</h3>

              <p>📍 Jl. Simpang Lohbener, Indramayu</p>

              <p>
                Lokasi strategis dan mudah dijangkau dari berbagai
                area di sekitar Lohbener.
              </p>

              <a
                href="https://www.google.com/maps/search/?api=1&query=Jl.+Simpang+Lohbener,+Indramayu"
                target="_blank"
                rel="noopener noreferrer"
                className="btn-primary"
              >
                Buka di Google Maps
              </a>
            </div>

            <div className="map-wrapper">
              <iframe
                src="https://www.google.com/maps?q=Jl.+Simpang+Lohbener,+Indramayu&output=embed"
                loading="lazy"
                referrerPolicy="no-referrer-when-downgrade"
                title="Lokasi Lestari Kost 2"
              />
            </div>
          </div>
        </div>
      </section>

      {/* CTA */}
      <section className="cta">
        <div className="container">
          <div className="cta-box">
            <h2>Butuh informasi lebih lanjut?</h2>

            <p>
              Hubungi pengelola Lestari Kost melalui WhatsApp
              untuk mendapatkan informasi kamar.
            </p>

            <a
              href="https://wa.me/6282321044595"
              target="_blank"
              rel="noopener noreferrer"
              className="btn-white"
            >
              Hubungi via WhatsApp
            </a>
          </div>
        </div>
      </section>

      {/* FOOTER */}
      <footer>
        <div className="container">
          <div className="footer-content">
            <div className="footer-brand">
              <h3>Lestari Kost</h3>

              <p>
                Tempat tinggal nyaman dan strategis di Lohbener,
                Indramayu.
              </p>
            </div>

            <div className="footer-links">
              <a href="#home">Beranda</a>
              <a href="#rooms">Kamar</a>
              <a href="#facilities">Fasilitas</a>
              <a href="#location">Lokasi</a>
            </div>
          </div>

          <div className="copyright">
            © {new Date().getFullYear()} Lestari Kost. All rights reserved.
          </div>
        </div>
      </footer>
    </>
  );
}
