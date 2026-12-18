
"use client";

import Link from "next/link";
import { useEffect, useState } from "react";

type Room = {
  id: number;
  room_number: string;
  name: string;
};

export default function ComplaintsPage() {
  const [form, setForm] = useState({
    name: "",
    phone: "",
    room_id: "",
    description: "",
  });

  const [rooms, setRooms] = useState<Room[]>([]);
  const [loadingRooms, setLoadingRooms] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [message, setMessage] = useState("");
  const [error, setError] = useState("");

  // Mengambil daftar kamar dari Laravel
  useEffect(() => {
    const fetchRooms = async () => {
      try {
        const apiUrl = process.env.NEXT_PUBLIC_API_URL;

        if (!apiUrl) {
          throw new Error("URL API belum dikonfigurasi.");
        }

        const response = await fetch(`${apiUrl}/complaint-rooms`);

        if (!response.ok) {
          throw new Error("Gagal mengambil daftar kamar.");
        }

        const result = await response.json();

        if (!result.success) {
          throw new Error(result.message || "Gagal mengambil kamar.");
        }

        setRooms(result.data || []);
      } catch (err) {
        console.error(err);
        setError("Daftar kamar gagal dimuat. Silakan coba kembali.");
      } finally {
        setLoadingRooms(false);
      }
    };

    fetchRooms();
  }, []);

  const handleChange = (
    e: React.ChangeEvent<
      HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement
    >
  ) => {
    setForm({
      ...form,
      [e.target.name]: e.target.value,
    });
  };

  // Mengirim pengaduan ke Laravel
  const handleSubmit = async (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();

    setMessage("");
    setError("");
    setSubmitting(true);

    try {
      const apiUrl = process.env.NEXT_PUBLIC_API_URL;

      if (!apiUrl) {
        throw new Error("URL API belum dikonfigurasi.");
      }

      const response = await fetch(`${apiUrl}/complaints`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify(form),
      });

      const result = await response.json();

      if (!response.ok) {
        if (result.errors) {
          const validationMessage = Object.values(result.errors)
            .flat()
            .join(" ");

          throw new Error(validationMessage);
        }

        throw new Error(
          result.message || "Pengaduan gagal dikirim."
        );
      }

      setMessage(
        result.message || "Pengaduan berhasil dikirim."
      );

      setForm({
        name: "",
        phone: "",
        room_id: "",
        description: "",
      });
    } catch (err) {
      setError(
        err instanceof Error
          ? err.message
          : "Terjadi kesalahan saat mengirim pengaduan."
      );
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <main
      style={{
        minHeight: "100vh",
        background: "#f8fafc",
        color: "#1e293b",
      }}
    >
      <nav
        style={{
          height: 76,
          background: "white",
          borderBottom: "1px solid #e5e7eb",
        }}
      >
        <div
          style={{
            maxWidth: 850,
            width: "92%",
            height: "100%",
            margin: "auto",
            display: "flex",
            alignItems: "center",
            justifyContent: "space-between",
          }}
        >
          <Link
            href="/"
            style={{
              fontSize: 22,
              fontWeight: 800,
              color: "#1e3a5f",
              textDecoration: "none",
            }}
          >
            Lestari<span style={{ color: "#4f7cac" }}>Kost</span>
          </Link>

          <Link
            href="/"
            style={{
              color: "#475569",
              fontWeight: 600,
              textDecoration: "none",
            }}
          >
            ← Kembali
          </Link>
        </div>
      </nav>

      <section style={{ padding: "60px 0" }}>
        <div
          style={{
            maxWidth: 850,
            width: "92%",
            margin: "auto",
            background: "white",
            padding: 40,
            borderRadius: 20,
            border: "1px solid #e2e8f0",
          }}
        >
          <h1
            style={{
              fontSize: 32,
              color: "#172033",
              marginBottom: 8,
            }}
          >
            Pengaduan
          </h1>

          <p
            style={{
              color: "#64748b",
              marginBottom: 30,
              lineHeight: 1.6,
            }}
          >
            Sampaikan keluhan Anda terkait kamar atau fasilitas Lestari Kost.
          </p>

          {message && (
            <div
              role="alert"
              style={{
                background: "#dcfce7",
                color: "#166534",
                padding: 14,
                borderRadius: 10,
                marginBottom: 20,
              }}
            >
              {message}
            </div>
          )}

          {error && (
            <div
              role="alert"
              style={{
                background: "#fee2e2",
                color: "#991b1b",
                padding: 14,
                borderRadius: 10,
                marginBottom: 20,
              }}
            >
              {error}
            </div>
          )}

          <form onSubmit={handleSubmit}>
            <div style={{ marginBottom: 20 }}>
              <label htmlFor="name">Nama</label>
              <input
                id="name"
                name="name"
                value={form.name}
                onChange={handleChange}
                placeholder="Masukkan nama Anda"
                required
                style={inputStyle}
              />
            </div>

            <div style={{ marginBottom: 20 }}>
              <label htmlFor="phone">No WhatsApp</label>
              <input
                id="phone"
                name="phone"
                type="tel"
                value={form.phone}
                onChange={handleChange}
                placeholder="Contoh: 081234567890"
                required
                style={inputStyle}
              />
            </div>

            <div style={{ marginBottom: 20 }}>
              <label htmlFor="room_id">No Kamar</label>

              <select
                id="room_id"
                name="room_id"
                value={form.room_id}
                onChange={handleChange}
                required
                disabled={loadingRooms || rooms.length === 0}
                style={inputStyle}
              >
                <option value="">
                  {loadingRooms
                    ? "Memuat daftar kamar..."
                    : "Pilih kamar"}
                </option>

                {rooms.map((room) => (
                  <option key={room.id} value={room.id}>
                    {room.room_number || room.name}
                  </option>
                ))}
              </select>

              <small style={{ color: "#64748b" }}>
                {loadingRooms
                  ? "Sedang mengambil data kamar."
                  : `${rooms.length} kamar tersedia dalam daftar.`}
              </small>
            </div>

            <div style={{ marginBottom: 20 }}>
              <label htmlFor="description">Isi Keluhan</label>

              <textarea
                id="description"
                name="description"
                value={form.description}
                onChange={handleChange}
                placeholder="Tuliskan keluhan Anda..."
                required
                style={{
                  ...inputStyle,
                  minHeight: 130,
                  resize: "vertical",
                }}
              />
            </div>

            <button
              type="submit"
              disabled={submitting || loadingRooms || rooms.length === 0}
              style={{
                background: submitting ? "#64748b" : "#1e3a5f",
                color: "white",
                border: 0,
                padding: "13px 24px",
                borderRadius: 9,
                fontWeight: 700,
                fontSize: 14,
                cursor: submitting ? "not-allowed" : "pointer",
                opacity: submitting || loadingRooms ? 0.7 : 1,
              }}
            >
              {submitting ? "Mengirim..." : "Kirim Pengaduan"}
            </button>
          </form>
        </div>
      </section>
    </main>
  );
}

const inputStyle: React.CSSProperties = {
  display: "block",
  width: "100%",
  padding: "12px 14px",
  marginTop: 8,
  border: "1px solid #cbd5e1",
  borderRadius: 10,
  fontSize: 14,
  fontFamily: "Arial, Helvetica, sans-serif",
  color: "#1e293b",
  background: "white",
  boxSizing: "border-box",
};
