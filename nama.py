mhs = [
    ["kipli", "199773","0"],
    ["Parel", "19251314", "100"]
]
print("-"*50)
print(f"{'No':<15}{'Nama':<15}{'NIM':<15}{'Nilai':<10}")
print("-"*50)
no = 1
for data in mhs:
    for i in data:
        if i == data[0]:
            print(f"{no:<15}{i:<15}", end="")
        else:
            print(f"{i:<15}", end="")
    print()
    no += 1
print("-"*50)