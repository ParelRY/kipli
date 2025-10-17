jumlah = int(input("masukan jumlah data:"))
mhs = []
for i in range(jumlah):
    print(f"\ndata ke - {i+1}")
    nama = input("masukan nama siswa: ")
    nim = input("masukan nim siswa: ")
    nilai = int(input("masukan nilai siswa "))
    mhs.append([nama,nim,nilai])


print("\n"+"-"*50)
print(f"{'no':<5}{'nama':<15}{'nim':<15}{'nilai':^10}")
print("-"*50)

for i in range(len(mhs)):
    print(f"{i+1:<5}", end="")
    for j in range(len(mhs[i])):
        print(f"{str(mhs[i][j]):<15}", end="")
    print()
print("-"*50)