buah = ["pisang,apel,mangga"]
for i in range (len (buah)):
    print("buah ke ", i+1, "adalah", buah [i],)

    jumlah = int(input("masukan jumlah data: "))
    data_mhs =""

    for i in range(1, jumlah+1):
     nama = input("masukan nama mahasiswa:")
     data_mhs += f"mahasiswa ke-{1}  adalah {nama}\n"


     print("\nmahasiswa kelas 19.1b.13")
     print(data_mhs)

     #range(star,stop,step)
     for i in range(1, 100, 50):
        print(i)


print("mahasiswa kelas 19.1B.13")
print("data_mhs")

# RANGE (star,stop,step)

for i in range(1, 100, 50):
   star = int(input("masukan nilai awal (star): "))
   stop = int(input("masukan nilai akhir(stop): "))
   step = int(input("masukan langkah (step): ")) 
   
   print("\nhasil range: ")
   for i  in range(1, 100, 50 ):
      print(i)