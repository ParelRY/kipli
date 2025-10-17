import tkinter as tk
from tkinter import messagebox

# Data baju
baju_data = {
    "A": {"jenis": "Kaos", "harga_dasar": 50000},
    "B": {"jenis": "Kemeja", "harga_dasar": 80000},
    "C": {"jenis": "Jaket", "harga_dasar": 120000}
}

# Tambahan harga per ukuran
tambah_harga = {"S": 0, "M": 10000, "L": 20000}

def hitung():
    kode = kode_entry.get().upper()
    ukuran = ukuran_entry.get().upper()

    if kode in baju_data and ukuran in tambah_harga:
        dasar = baju_data[kode]["harga_dasar"]
        tambahan = tambah_harga[ukuran]
        total = dasar + tambahan

        # Tampilkan hasil sementara
        hasil.set(
            f"Jenis Baju   : {baju_data[kode]['jenis']}\n"
            f"Harga Dasar  : Rp {dasar:,}\n"
            f"Ukuran       : {ukuran}\n"
            f"Tambahan     : Rp {tambahan:,}\n"
            f"Total Harga  : Rp {total:,}"
        )

        # Simpan ke global untuk struk
        global data_struk
        data_struk = {
            "kode": kode,
            "jenis": baju_data[kode]["jenis"],
            "dasar": dasar,
            "ukuran": ukuran,
            "tambahan": tambahan,
            "total": total
        }
    else:
        messagebox.showerror("Error", "Kode atau ukuran tidak valid!")

def cetak_struk():
    try:
        struk_text.delete(1.0, tk.END)
        struk_text.insert(
            tk.END,
            f"===== STRUK PEMBELIAN =====\n"
            f"Kode Baju     : {data_struk['kode']}\n"
            f"Jenis Baju    : {data_struk['jenis']}\n"
            f"Harga Dasar   : Rp {data_struk['dasar']:,}\n"
            f"Ukuran        : {data_struk['ukuran']}\n"
            f"Tambahan      : Rp {data_struk['tambahan']:,}\n"
            f"Total Harga   : Rp {data_struk['total']:,}\n"
            f"===========================\n"
            f"Terima Kasih!"
        )
    except:
        messagebox.showerror("Error", "Hitung dulu sebelum mencetak struk.")

# Setup GUI
root = tk.Tk()
root.title("Kalkulator Harga Baju + Struk")

# Input kode
tk.Label(root, text="Kode Baju (A/B/C):").grid(row=0, column=0, padx=10, pady=5, sticky="w")
kode_entry = tk.Entry(root)
kode_entry.grid(row=0, column=1, padx=10, pady=5)

# Input ukuran
tk.Label(root, text="Ukuran (S/M/L):").grid(row=1, column=0, padx=10, pady=5, sticky="w")
ukuran_entry = tk.Entry(root)
ukuran_entry.grid(row=1, column=1, padx=10, pady=5)

# Tombol hitung
tk.Button(root, text="Hitung Harga", command=hitung).grid(row=2, columnspan=2, pady=10)

# Output hasil
hasil = tk.StringVar()
tk.Label(root, textvariable=hasil, justify="left", font=("Arial", 10)).grid(row=3, columnspan=2, padx=10, pady=10)

# Tombol cetak struk
tk.Button(root, text="Cetak Struk", command=cetak_struk).grid(row=4, columnspan=2, pady=10)

# Tempat tampil struk
struk_text = tk.Text(root, height=10, width=40)
struk_text.grid(row=5, columnspan=2, padx=10, pady=10)

root.mainloop()