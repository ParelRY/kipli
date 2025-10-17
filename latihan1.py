#operator bitwise
x = 5 # 0101
y = 3 # 0011
z = x | y #0111 -> hasilnya 7

# operator idetitas
x = [1 , 2 , 3]
y = x
print(x is y) # true

# operator keanggotaan 
angka = [1 , 2, 3 , 4 , 5]
print(5 in angka)
print(3 not in angka)