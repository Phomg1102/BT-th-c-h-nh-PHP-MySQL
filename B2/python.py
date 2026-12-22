# Viết mã nguồn Python 3 của bạn tại đây
class Pheptinh:
    def __init__(self, a, b):
        self.a = a
        self.b = b
class Cong(Pheptinh):
    def tinh(self):
        return self.a + self.b
class Tru(Pheptinh):
    def tinh(self):
        return self.a - self.b
class Nhan(Pheptinh):
    def tinh(self):
        return self.a * self.b

a = float(input("Nhap so a:"))
b = float(input("Nhap so b:"))

phep_cong = Cong(a, b)
phep_tru = Tru(a, b)
phep_nhan = Nhan(a, b)

print("Tong:", phep_cong,tinh())
print("Hieu:", phep_tru,tinh())
print("Nhan:", phep_nhan,tinh())