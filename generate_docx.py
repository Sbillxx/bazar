from docx import Document
from docx.shared import Pt
from docx.enum.text import WD_ALIGN_PARAGRAPH

def create_report():
    doc = Document()

    # Title Page
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run("LAPORAN AKHIR PRAKTIKUM PEMROGRAMAN INTERNET\nSISTEM INFORMASI MANAJEMEN BAZAR (BAZARGATE)")
    run.bold = True
    run.font.size = Pt(16)

    doc.add_paragraph("\n" * 5)
    
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run("NASKAH UJIAN AKHIR SEMESTER GASAL\nTAHUN AKADEMIK 2025/2026")
    run.bold = True
    run.font.size = Pt(14)

    doc.add_paragraph("\n" * 2)
    
    details = [
        ("Mata Kuliah", ": Praktikum Pemrograman Internet"),
        ("Program Studi", ": Teknik Informatika"),
        ("Fakultas", ": Teknik"),
        ("Universitas", ": Universitas Perjuangan Tasikmalaya"),
    ]
    
    for label, value in details:
        p = doc.add_paragraph()
        p.add_run(f"{label:<20} {value}")

    doc.add_paragraph("\n" * 3)
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.add_run("Disusun Oleh:\nNama: [Isi Nama Kamu]\nNIM: [Isi NIM Kamu]\nKelas: [Isi Kelas Kamu]")

    doc.add_page_break()

    # Content
    sections = [
        ("PENJELASAN TEMA SISTEM", "Sistem informasi yang dibangun berjudul 'BazarGate'. Sistem ini bertema manajemen event penjualan (Bazar) yang bertujuan untuk mendigitalisasi proses pengelolaan data peserta (tenant), produk, dan pencatatan transaksi."),
        ("PERANCANGAN DATABASE & ERD", "Sistem ini dibangun menggunakan database MySQL bernama bazar_db. Database telah dinormalisasi untuk menghindari redundansi data dan menggunakan relasi antar tabel (Foreign Key) agar data terintegrasi secara konsisten."),
        ("PENJELASAN HALAMAN SISTEM", "3.1 Halaman Front-End (Public): Menampilkan info bazar dinamis.\n3.2 Halaman Login: Keamanan menggunakan Session PHP.\n3.3 Dashboard Admin: Rekapitulasi data.\n3.4 CRUD Bazar: Manajemen event.\n3.5 CRUD Tenant: Manajemen peserta.\n3.6 CRUD Produk: Manajemen inventori.\n3.7 CRUD Admin: Manajemen akses.\n3.8 CRUD Transaksi: Histori penjualan."),
    ]

    for title, content in sections:
        doc.add_heading(title, level=1)
        doc.add_paragraph(content)

    doc.save("Laporan_UAS_BazarGate.docx")
    print("Success: Laporan_UAS_BazarGate.docx created.")

if __name__ == "__main__":
    try:
        create_report()
    except Exception as e:
        print(f"Error: {e}")
