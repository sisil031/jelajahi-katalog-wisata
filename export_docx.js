// export_docx.js - Generate properly formatted MANUAL_BOOK DOCX
async function exportDocx(){
  const btn=document.getElementById('btnDocx');
  btn.innerHTML='<span style="font-size:18pt">⏳</span> Memproses...';
  btn.disabled=true;

  try{
    const{Document,Packer,Paragraph,TextRun,Table,TableRow,TableCell,
      AlignmentType,BorderStyle,WidthType,ShadingType,PageBreak}=docx;

    const F='Times New Roman', SZ=24, LN=432;
    const pgProps={page:{size:{width:11906,height:16838},margin:{top:1701,right:1701,bottom:1701,left:2268}}};
    const bdr={top:{style:BorderStyle.SINGLE,size:1,color:'000000'},bottom:{style:BorderStyle.SINGLE,size:1,color:'000000'},left:{style:BorderStyle.SINGLE,size:1,color:'000000'},right:{style:BorderStyle.SINGLE,size:1,color:'000000'}};

    // Helpers
    const tr=(t,o={})=>new TextRun({text:t,font:F,size:o.sz||SZ,bold:o.b,italics:o.i});
    const ctr=(runs,o={})=>new Paragraph({alignment:o.a||AlignmentType.LEFT,spacing:{before:o.sb||0,after:o.sa||0,line:o.ln||LN},indent:o.ind?{firstLine:720}:o.il?{left:o.il}:undefined,children:Array.isArray(runs)?runs:[runs]});
    const blank=()=>ctr([tr('')]);

    function chapTitle(l1,l2){
      const c=[ctr([tr(l1,{sz:32,b:true})],{a:AlignmentType.CENTER,sa:l2?0:360})];
      if(l2) c.push(ctr([tr(l2,{sz:32,b:true})],{a:AlignmentType.CENTER,sa:360}));
      return c;
    }
    function secH(t){return ctr([tr(t.toUpperCase(),{sz:28,b:true})],{sb:480,sa:240});}
    function subH(t){return ctr([tr(t,{sz:SZ,b:true})],{sb:320,sa:160});}
    function para(t,o={}){
      let runs;
      if(typeof t==='string') runs=[tr(t,{b:o.b,i:o.i})];
      else runs=t.map(r=>tr(r.t||r.text,{b:r.b||r.bold,i:r.i||r.italics,sz:r.sz}));
      return ctr(runs,{a:o.center?AlignmentType.CENTER:AlignmentType.JUSTIFIED,sa:200,ind:!o.noIndent,ln:o.ln});
    }
    function numItem(num,text,boldPre){
      const runs=[];
      if(boldPre){runs.push(tr(num+'. '+boldPre+' ',{b:true}));runs.push(tr(text));}
      else{runs.push(tr(num+'. '+text));}
      return ctr(runs,{a:AlignmentType.JUSTIFIED,sa:80,il:720});
    }
    function bulletItem(text,boldPre){
      const runs=[tr('\u2022  ')];
      if(boldPre){runs.push(tr(boldPre+' ',{b:true}));runs.push(tr(text));}
      else runs.push(tr(text));
      return ctr(runs,{a:AlignmentType.JUSTIFIED,sa:80,il:720});
    }
    function mkTable(headers,rows){
      const hRow=new TableRow({children:headers.map(h=>new TableCell({borders:bdr,shading:{type:ShadingType.CLEAR,fill:'F0F0F0'},children:[ctr([tr(h,{sz:22,b:true})],{sa:0})]}))});
      const dRows=rows.map(r=>new TableRow({children:r.map(c=>{
        const txt=typeof c==='string'?c:c.t;const bo=typeof c==='object'?c.b:false;const it=typeof c==='object'?c.i:false;
        return new TableCell({borders:bdr,children:[ctr([tr(txt,{sz:22,b:bo,i:it})],{sa:0})]});
      })}));
      return new Table({width:{size:100,type:WidthType.PERCENTAGE},rows:[hRow,...dRows]});
    }

    // ===== COVER =====
    const cover={properties:{...pgProps},children:[
      ...Array(5).fill(0).map(()=>blank()),
      ctr([tr('UNIVERSITAS GUNADARMA',{sz:28,b:true})],{a:AlignmentType.CENTER}),
      ctr([tr('FAKULTAS ILMU KOMPUTER DAN TEKNOLOGI INFORMASI',{sz:SZ})],{a:AlignmentType.CENTER}),
      ctr([tr('PROGRAM STUDI SISTEM INFORMASI',{sz:22})],{a:AlignmentType.CENTER,sa:600}),
      ctr([tr('\uD83C\uDFE9',{sz:120})],{a:AlignmentType.CENTER,sa:600}),
      ctr([tr('MANUAL BOOK',{sz:36,b:true})],{a:AlignmentType.CENTER}),
      ctr([tr('APLIKASI KATALOG WISATA',{sz:36,b:true})],{a:AlignmentType.CENTER}),
      ctr([tr('"JELAJAHI"',{sz:36,b:true})],{a:AlignmentType.CENTER,sa:400}),
      ctr([tr('Ujian Praktikum Sistem Multimedia',{sz:28,i:true})],{a:AlignmentType.CENTER}),
      ctr([tr('Tahun Akademik 2025/2026',{sz:28,i:true})],{a:AlignmentType.CENTER,sa:800}),
      ctr([tr('Disusun oleh:',{b:true})],{a:AlignmentType.CENTER,ln:480}),
      ctr([tr('[Nama Mahasiswa]')],{a:AlignmentType.CENTER,ln:480}),
      ctr([tr('[NPM]')],{a:AlignmentType.CENTER,ln:480}),
      ctr([tr('[Kelas]')],{a:AlignmentType.CENTER,sa:800,ln:480}),
      ctr([tr('DEPOK',{b:true})],{a:AlignmentType.CENTER}),
      ctr([tr('2026',{b:true})],{a:AlignmentType.CENTER}),
    ]};

    // ===== DAFTAR ISI =====
    const tocItems=['HALAMAN JUDUL','DAFTAR ISI',
      'BAB I \u2014 PENDAHULUAN','    1.1 Latar Belakang','    1.2 Rumusan Masalah','    1.3 Tujuan','    1.4 Manfaat','    1.5 Batasan Masalah',
      'BAB II \u2014 LANDASAN TEORI','    2.1 Sistem Multimedia','    2.2 CodeIgniter 4','    2.3 Arsitektur MVC','    2.4 MySQL',
      'BAB III \u2014 IMPLEMENTASI SISTEM','    3.1 Kebutuhan Sistem','    3.2 Struktur Database','    3.3 Fitur Aplikasi','    3.4 Struktur File Proyek',
      'BAB IV \u2014 PENGUJIAN',
      'BAB V \u2014 KESIMPULAN DAN SARAN','    5.1 Kesimpulan','    5.2 Saran',
      'DAFTAR PUSTAKA'];
    const toc={properties:{...pgProps},children:[
      ...chapTitle('DAFTAR ISI'),
      ...tocItems.map(item=>{
        const sub=item.startsWith('    ');
        return ctr([tr(item.trim())],{sa:120,il:sub?720:0});
      })
    ]};

    // ===== BAB I =====
    const bab1={properties:{...pgProps},children:[
      ...chapTitle('BAB I','PENDAHULUAN'),
      secH('1.1 Latar Belakang'),
      para('Perkembangan teknologi informasi yang semakin pesat memberikan dampak signifikan terhadap berbagai sektor kehidupan, termasuk sektor pariwisata. Indonesia sebagai negara kepulauan terbesar di dunia memiliki kekayaan destinasi wisata yang sangat beragam, mulai dari wisata alam, budaya, hingga wisata sejarah. Namun, informasi mengenai destinasi-destinasi wisata tersebut seringkali tersebar dan tidak terkelola dengan baik dalam satu platform yang terintegrasi.'),
      para('Dalam mata kuliah Sistem Multimedia pada Program Studi Sistem Informasi Universitas Gunadarma, mahasiswa dituntut untuk mampu mengembangkan aplikasi berbasis web yang mengintegrasikan elemen-elemen multimedia seperti teks, gambar, dan interaksi pengguna. Hal ini sejalan dengan kebutuhan akan sistem informasi pariwisata yang dapat menyajikan data destinasi wisata secara visual dan informatif.'),
      para([{t:'Berdasarkan latar belakang tersebut, dikembangkanlah aplikasi '},{t:'"JELAJAHI"',b:true},{t:' \u2014 sebuah katalog destinasi wisata Indonesia berbasis web yang dibangun menggunakan framework CodeIgniter 4. Aplikasi ini menerapkan konsep CRUD (Create, Read, Update, Delete) dengan dukungan manajemen file multimedia (upload gambar) serta antarmuka pengguna yang modern dan responsif.'}]),
      para('Aplikasi JELAJAHI dirancang untuk menampilkan informasi destinasi wisata secara menarik dengan menggabungkan elemen visual berupa foto destinasi, deskripsi informatif, kategorisasi wisata, serta lokasi geografis. Desain antarmuka menggunakan tema gelap (dark mode) dengan efek 3D, animasi partikel, dan transisi halus yang mencerminkan penerapan konsep multimedia dalam pengembangan web.'),

      secH('1.2 Rumusan Masalah'),
      para('Berdasarkan latar belakang yang telah diuraikan, rumusan masalah dalam pengembangan aplikasi ini adalah sebagai berikut:',{noIndent:true}),
      numItem('1','Bagaimana merancang dan mengimplementasikan aplikasi katalog wisata berbasis web yang mendukung operasi CRUD secara lengkap?'),
      numItem('2','Bagaimana mengintegrasikan elemen multimedia (gambar destinasi) ke dalam sistem pengelolaan data wisata?'),
      numItem('3','Bagaimana membangun antarmuka pengguna yang menarik, responsif, dan sesuai dengan prinsip-prinsip desain modern berbasis multimedia?'),
      numItem('4','Bagaimana menerapkan arsitektur MVC (Model-View-Controller) menggunakan framework CodeIgniter 4 untuk membangun aplikasi web yang terstruktur?'),

      secH('1.3 Tujuan'),
      para('Tujuan dari pengembangan aplikasi JELAJAHI adalah:',{noIndent:true}),
      numItem('1','Mengembangkan aplikasi web katalog destinasi wisata Indonesia yang fungsional dengan fitur CRUD lengkap.'),
      numItem('2','Menerapkan konsep sistem multimedia dalam pengembangan aplikasi web, khususnya dalam pengelolaan konten gambar dan desain antarmuka interaktif.'),
      numItem('3','Mengimplementasikan framework CodeIgniter 4 dengan arsitektur MVC untuk menghasilkan kode yang terstruktur, modular, dan mudah dipelihara.'),
      numItem('4','Membangun antarmuka pengguna (UI) yang modern dengan efek visual 3D, animasi, dan tema gelap yang profesional.'),
      numItem('5','Memenuhi capaian pembelajaran mata kuliah Sistem Multimedia pada Program Studi Sistem Informasi Universitas Gunadarma tahun akademik 2025/2026.'),

      secH('1.4 Manfaat'),
      para('Manfaat yang diharapkan dari pengembangan aplikasi ini meliputi:',{noIndent:true}),
      numItem('1','Meningkatkan pemahaman dan keterampilan dalam pengembangan aplikasi web berbasis multimedia menggunakan framework modern.','Bagi Mahasiswa:'),
      numItem('2','Menyediakan platform digital untuk mengenal dan mengeksplorasi berbagai destinasi wisata Indonesia secara visual dan informatif.','Bagi Pengguna:'),
      numItem('3','Menjadi referensi implementasi sistem CRUD berbasis multimedia yang dapat dikembangkan lebih lanjut.','Bagi Akademik:'),

      secH('1.5 Batasan Masalah'),
      para('Batasan masalah dalam pengembangan aplikasi ini meliputi:',{noIndent:true}),
      numItem('1','Aplikasi dikembangkan sebagai aplikasi web berbasis server lokal (localhost) menggunakan XAMPP.'),
      numItem('2','Database menggunakan MySQL dengan satu tabel utama yaitu galleries.'),
      numItem('3','Format gambar yang didukung terbatas pada JPG, PNG, GIF, dan WEBP dengan ukuran maksimum 2 MB.'),
      numItem('4','Aplikasi tidak memiliki sistem autentikasi pengguna (login/register).'),
      numItem('5','Data destinasi wisata bersifat contoh (sample data) untuk keperluan demonstrasi.'),
    ]};

    // ===== BAB II =====
    const bab2={properties:{...pgProps},children:[
      ...chapTitle('BAB II','LANDASAN TEORI'),
      secH('2.1 Sistem Multimedia'),
      para('Sistem multimedia adalah sistem yang menggabungkan berbagai media digital seperti teks, gambar, audio, video, dan animasi dalam satu platform interaktif. Dalam konteks web, sistem multimedia memungkinkan penyajian informasi yang lebih kaya dan engaging dibandingkan dengan media tunggal. Aplikasi JELAJAHI mengimplementasikan konsep multimedia melalui integrasi foto destinasi, teks deskriptif, animasi CSS/JavaScript, dan efek visual interaktif.'),
      secH('2.2 CodeIgniter 4'),
      para('CodeIgniter 4 adalah framework PHP open-source yang ringan dan cepat untuk pengembangan aplikasi web. Framework ini mengikuti pola arsitektur MVC dan menyediakan berbagai fitur bawaan seperti routing, validasi form, manajemen database, serta keamanan bawaan (XSS filtering, CSRF protection). CodeIgniter 4 dipilih karena dokumentasinya yang lengkap, kurva pembelajaran yang rendah, serta performa yang optimal.'),
      secH('2.3 Arsitektur MVC'),
      para('MVC (Model-View-Controller) adalah pola arsitektur perangkat lunak yang memisahkan aplikasi menjadi tiga komponen utama:'),
      bulletItem('Mengelola data dan logika bisnis. Pada aplikasi ini diwakili oleh GalleryModel.php yang menangani operasi database.','Model \u2014'),
      bulletItem('Menangani tampilan antarmuka pengguna. File-file view terletak di folder app/Views/gallery/.','View \u2014'),
      bulletItem('Menjadi penghubung antara Model dan View, menangani request dan response. Diwakili oleh Gallery.php.','Controller \u2014'),
      secH('2.4 MySQL'),
      para('MySQL adalah sistem manajemen basis data relasional (RDBMS) yang bersifat open-source. MySQL digunakan sebagai penyimpan data destinasi wisata dengan tabel galleries yang menyimpan informasi judul, deskripsi, kategori, lokasi, dan nama file gambar.'),
    ]};

    // ===== BAB III =====
    const bab3={properties:{...pgProps},children:[
      ...chapTitle('BAB III','IMPLEMENTASI SISTEM'),
      secH('3.1 Kebutuhan Sistem'),
      subH('3.1.1 Kebutuhan Perangkat Lunak'),
      mkTable(['No','Software','Versi','Keterangan'],[
        ['1','XAMPP','8.1+','Web server (Apache + MySQL + PHP)'],
        ['2','PHP','8.1+','Bahasa pemrograman server-side'],
        ['3','MySQL','8.0+','Database management system'],
        ['4','CodeIgniter','4.6.5','PHP framework (MVC)'],
        ['5','Bootstrap','5.3.3','CSS framework (CDN)'],
        ['6','Browser','Modern','Chrome / Firefox / Edge'],
      ]),
      subH('3.1.2 Kebutuhan Perangkat Keras'),
      mkTable(['No','Komponen','Spesifikasi Minimum'],[
        ['1','Processor','Intel Core i3 / AMD Ryzen 3'],
        ['2','RAM','4 GB'],
        ['3','Storage','500 MB (untuk aplikasi)'],
        ['4','Monitor','Resolusi 1366 x 768'],
      ]),
      secH('3.2 Struktur Database'),
      para([{t:'Aplikasi menggunakan database '},{t:'db_sismul',b:true},{t:' dengan satu tabel utama:'}]),
      subH('Tabel: galleries'),
      mkTable(['Kolom','Tipe Data','Keterangan'],[
        ['id','INT(11) AUTO_INCREMENT','Primary Key'],
        ['judul','VARCHAR(255)','Nama destinasi wisata'],
        ['deskripsi','TEXT','Deskripsi destinasi'],
        ['kategori','VARCHAR(100)','Kategori wisata'],
        ['fotografer','VARCHAR(100)','Lokasi / Provinsi'],
        ['gambar','VARCHAR(255)','Nama file / URL gambar'],
        ['created_at','DATETIME','Waktu data dibuat'],
        ['updated_at','DATETIME','Waktu data diperbarui'],
      ]),
      secH('3.3 Fitur Aplikasi'),
      mkTable(['No','Fitur','Deskripsi'],[
        ['1','Halaman Utama (Index)','Menampilkan katalog destinasi wisata dengan section Karya Unggulan dan grid card'],
        ['2','Tambah Destinasi (Create)','Form input data destinasi baru dengan upload gambar, drag & drop, dan preview'],
        ['3','Detail Destinasi (Show)','Halaman detail dengan foto besar, deskripsi lengkap, info lokasi, dan destinasi serupa'],
        ['4','Edit Destinasi (Update)','Form edit data dan penggantian gambar dengan preview gambar lama dan baru'],
        ['5','Hapus Destinasi (Delete)','Konfirmasi hapus data beserta file gambar fisik dari server'],
        ['6','Karya Unggulan','Section banner 3 destinasi teratas dengan overlay gradient dan hover effect'],
        ['7','Validasi Form','Validasi server-side dan client-side untuk semua field input'],
        ['8','Efek Visual','Dark mode, particle background, 3D tilt cards, scroll reveal, animasi loading'],
      ]),
      secH('3.4 Struktur File Proyek'),
      mkTable(['File / Folder','Fungsi'],[
        ['app/Controllers/Gallery.php','Controller utama \u2014 logika CRUD'],
        ['app/Models/GalleryModel.php','Model \u2014 operasi database & validasi'],
        ['app/Views/gallery/index.php','View halaman utama katalog'],
        ['app/Views/gallery/show.php','View halaman detail destinasi'],
        ['app/Views/gallery/create.php','View form tambah destinasi'],
        ['app/Views/gallery/edit.php','View form edit destinasi'],
        ['app/Config/Routes.php','Konfigurasi routing URL'],
        ['public/uploads/','Folder penyimpanan file gambar'],
        ['database/db_sismul.sql','File SQL schema & sample data'],
      ]),
    ]};

    // ===== BAB IV =====
    const chk='\u2714';
    const bab4={properties:{...pgProps},children:[
      ...chapTitle('BAB IV','PENGUJIAN'),
      secH('4.1 Pengujian Fungsional'),
      mkTable(['No','Skenario Pengujian','Hasil yang Diharapkan','Status'],[
        ['1','Mengakses halaman utama','Menampilkan Karya Unggulan dan grid 10 destinasi',chk+' Berhasil'],
        ['2','Klik card destinasi','Navigasi ke halaman detail dengan deskripsi lengkap',chk+' Berhasil'],
        ['3','Tambah destinasi baru dengan gambar valid','Data tersimpan, gambar terupload, redirect ke index',chk+' Berhasil'],
        ['4','Tambah destinasi tanpa mengisi field wajib','Menampilkan pesan error validasi',chk+' Berhasil'],
        ['5','Upload gambar lebih dari 2 MB','Menampilkan pesan error ukuran file',chk+' Berhasil'],
        ['6','Upload file non-gambar (.pdf, .exe)','Menampilkan pesan error format file',chk+' Berhasil'],
        ['7','Edit data destinasi tanpa mengganti gambar','Data terupdate, gambar lama tetap tersimpan',chk+' Berhasil'],
        ['8','Edit data dan mengganti gambar','Gambar lama dihapus, gambar baru tersimpan',chk+' Berhasil'],
        ['9','Hapus destinasi (konfirmasi "OK")','Data & file gambar terhapus dari server',chk+' Berhasil'],
        ['10','Hapus destinasi (konfirmasi "Batal")','Data tetap, tidak ada perubahan',chk+' Berhasil'],
        ['11','Halaman detail menampilkan destinasi serupa','Menampilkan max 3 destinasi dengan kategori sama',chk+' Berhasil'],
        ['12','Drag & drop gambar ke area upload','Preview gambar muncul otomatis',chk+' Berhasil'],
      ]),
      secH('4.2 Pengujian Tampilan'),
      mkTable(['No','Aspek','Keterangan','Status'],[
        ['1','Responsive Design','Tampilan menyesuaikan ukuran layar',chk+' Berhasil'],
        ['2','Dark Mode Theme','Warna gelap dengan aksen emerald (#10b981)',chk+' Berhasil'],
        ['3','Particle Background','Animasi partikel berjalan lancar',chk+' Berhasil'],
        ['4','3D Card Hover Effect','Efek tilt dan shadow pada kartu',chk+' Berhasil'],
        ['5','Scroll Reveal Animation','Elemen muncul saat di-scroll',chk+' Berhasil'],
      ]),
    ]};

    // ===== BAB V =====
    const bab5={properties:{...pgProps},children:[
      ...chapTitle('BAB V','KESIMPULAN DAN SARAN'),
      secH('5.1 Kesimpulan'),
      para('Berdasarkan hasil perancangan, implementasi, dan pengujian yang telah dilakukan, dapat diambil kesimpulan sebagai berikut:'),
      numItem('1','Aplikasi JELAJAHI berhasil dikembangkan sebagai sistem katalog destinasi wisata Indonesia berbasis web yang menerapkan operasi CRUD secara lengkap dan fungsional menggunakan framework CodeIgniter 4 dengan arsitektur MVC.'),
      numItem('2','Integrasi elemen multimedia telah berhasil diimplementasikan melalui fitur upload gambar destinasi dengan validasi tipe dan ukuran file, preview gambar real-time, serta mekanisme drag and drop yang meningkatkan pengalaman pengguna.'),
      numItem('3','Antarmuka pengguna yang dibangun telah memenuhi prinsip desain modern dengan penggunaan tema gelap (dark mode), efek visual 3D, animasi partikel, scroll reveal, dan transisi halus yang menciptakan pengalaman interaktif yang menarik.'),
      numItem('4','Pengelolaan file fisik gambar telah ditangani dengan baik, termasuk penyimpanan file saat upload, penggantian otomatis saat edit, dan penghapusan file saat data dihapus dari database, sehingga tidak terjadi penumpukan file yang tidak terpakai.'),
      numItem('5','Seluruh fitur aplikasi telah diuji dan berfungsi sesuai dengan yang diharapkan, meliputi CRUD data, validasi form, manajemen gambar, halaman detail, serta tampilan responsif di berbagai ukuran layar.'),
      secH('5.2 Saran'),
      para('Untuk pengembangan lebih lanjut, berikut beberapa saran yang dapat dipertimbangkan:',{noIndent:true}),
      numItem('1','Menambahkan sistem autentikasi (login dan register) untuk membatasi akses pengelolaan data hanya kepada administrator.'),
      numItem('2','Mengintegrasikan Google Maps API untuk menampilkan lokasi destinasi wisata secara interaktif pada peta.'),
      numItem('3','Menambahkan fitur pencarian dan filter berdasarkan kategori, lokasi, atau kata kunci.'),
      numItem('4','Mengimplementasikan fitur rating dan review dari pengunjung untuk setiap destinasi.'),
      numItem('5','Melakukan deployment ke server hosting agar aplikasi dapat diakses secara online.'),
      numItem('6','Menambahkan dukungan multimedia lanjutan seperti video dan virtual tour 360\u00B0.'),
    ]};

    // ===== DAFTAR PUSTAKA =====
    const refs=[
      {a:'CodeIgniter Foundation. (2025). ',t:'CodeIgniter 4 User Guide',u:'. https://codeigniter.com/user_guide/'},
      {a:'Bootstrap Team. (2025). ',t:'Bootstrap 5 Documentation',u:'. https://getbootstrap.com/docs/5.3/'},
      {a:'Kementerian Pariwisata dan Ekonomi Kreatif RI. (2025). ',t:'Wonderful Indonesia \u2014 Destinasi Wisata',u:'. https://www.indonesia.travel/'},
      {a:'Mozilla Developer Network. (2025). ',t:'Web Technologies Documentation',u:'. https://developer.mozilla.org/'},
      {a:'PHP Group. (2025). ',t:'PHP 8.1 Documentation',u:'. https://www.php.net/docs.php'},
      {a:'Oracle Corporation. (2025). ',t:'MySQL 8.0 Reference Manual',u:'. https://dev.mysql.com/doc/refman/8.0/en/'},
    ];
    const dafPus={properties:{...pgProps},children:[
      ...chapTitle('DAFTAR PUSTAKA'),
      ...refs.map(r=>ctr([tr(r.a),tr(r.t,{i:true}),tr(r.u)],{a:AlignmentType.JUSTIFIED,sa:320})),
    ]};

    // ===== FOOTER (last paragraph in daftar pustaka) =====
    dafPus.children.push(blank(),blank(),
      ctr([tr('Manual Book \u2014 Aplikasi JELAJAHI \u2014 Sistem Multimedia \u2014 Universitas Gunadarma 2025/2026',{sz:20})],{a:AlignmentType.CENTER})
    );

    // ===== BUILD DOCUMENT =====
    const doc=new Document({
      creator:'JELAJAHI - Katalog Wisata',
      title:'Manual Book - JELAJAHI Katalog Wisata',
      description:'Manual Book Aplikasi JELAJAHI - Ujian Praktikum Sistem Multimedia',
      sections:[cover,toc,bab1,bab2,bab3,bab4,bab5,dafPus]
    });

    const blob=await Packer.toBlob(doc);
    const link=document.createElement('a');
    link.href=URL.createObjectURL(blob);
    link.download='MANUAL_BOOK_JELAJAHI.docx';
    link.click();
    URL.revokeObjectURL(link.href);

    btn.innerHTML='<span style="font-size:18pt">\u2705</span> Berhasil!';
    setTimeout(()=>{btn.innerHTML='<span style="font-size:18pt">&#128196;</span> Cetak DOCX';btn.disabled=false;},2000);
  }catch(e){
    console.error('Export DOCX Error:',e);
    alert('Gagal membuat DOCX: '+e.message);
    btn.innerHTML='<span style="font-size:18pt">&#128196;</span> Cetak DOCX';
    btn.disabled=false;
  }
}
