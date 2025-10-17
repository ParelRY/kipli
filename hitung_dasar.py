# Program Penjualan Baju dengan Diskon

print("=== PROGRAM PENJUALAN variel ===")

# Input dari user
nama = input("Masukkan nama pembeli: ")
kode = input("Masukkan kode baju (A/B/C): ").upper()
ukuran = input("Masukkan ukuran baju (S/M/L): ").upper()
jumlah = int(input("Masukkan jumlah beli: "))

# Daftar harga baju
harga = 0
jenis = ""

if kode == "A":  # Kaos
    jenis = "Kaos"
    if ukuran == "S":
        harga = 50000
    elif ukuran == "M":
        harga = 60000
    elif ukuran == "L":
        harga = 70000
elif kode == "B":  # Kemeja
    jenis = "Kemeja"
    if ukuran == "S":
        harga = 80000
    elif ukuran == "M":
        harga = 90000
    elif ukuran == "L":
        harga = 100000
elif kode == "C":  # Jaket
    jenis = "Jaket"
    if ukuran == "S":
        harga = 120000
    elif ukuran == "M":
        harga = 130000
    elif ukuran == "L":
        harga = 140000
else:
    print("Kode baju tidak valid!")
    exit()

# Hitung total harga
total_harga = harga * jumlah

# Diskon 5% jika jumlah beli > 3
if jumlah > 3:
    potongan = total_harga * 0.05
else:
    potongan = 0

total_bayar = total_harga - potongan

# Output hasil
print("\n=== STRUK PEMBELIAN ===")
print(f"Nama Pembeli   : {nama}")
print(f"Jenis Baju     : {jenis}")
print(f"Ukuran         : {ukuran}")
print(f"Harga Satuan   : Rp{harga:,}")
print(f"Jumlah Beli    : {jumlah}")
print(f"Total Harga    : Rp{total_harga:,}")
print(f"Potongan       : Rp{potongan:,}")
print(f"Total Bayar    : Rp{total_bayar:,}")
print("===========================")
print("BALIK LAGI NANTI KE SINI YA!")