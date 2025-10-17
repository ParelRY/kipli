# Input dari user
harga_per_kg = float(input("Masukkan harga mangga per kg (Rp): "))
berat_pembelian = float(input("Masukkan berat pembelian (kg): "))

# Proses perhitungan
total_bayar = harga_per_kg * berat_pembelian

# Output hasil
print("Harga yang harus dibayar pembeli adalah: Rp", total_bayar)
