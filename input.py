print("=+=+=+=+ Data Diri Mahasiswa =+=+=+=+")
nim = input ("NIM: ")
nama = input ("Nama Lengkap:")
jurusan =input ("Jurusan: ")
alamat = input("Alamat : ")

print("Hasil Cetak data diatas adalah")
print("Nim: "+ str(nim))
print("Nama : "+ str(nama))
print("Jurusan: "+ str(jurusan))
print("Alamat : "+ str(alamat))

#input output
nama = input("input nama : ") #string 
print ("nama anda: ", nama) 
umur =int(input("masukan umur: ")) #interger
print ("umur anda: ", umur, "tahun")
berat_badan = float(input("masukan berat badan:")) #float
print ("berat badan anda: ", berat_badan, "kg")
jawaban=input("apakah anda mahasiswa? (ya/tidak): ")#boleaan
is_mhs = (jawaban.lower()=="ya")
print ("status mahasiswa: ", is_mhs)
print ("""f nama saya adalah {nama}
       umur saya {umur}, berat badan saya  berat badan status mahasiswa saya adalah {is_mhs}""")
print ("apakah saya mahasiswa anda? (ya/tidak): ")#bolean