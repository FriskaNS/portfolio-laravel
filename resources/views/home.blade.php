@extends('layouts.main')

@section('content')
            <section id="about" class="about section">
            <div class="about-image">
                <img src="{{ asset('assets/profile.jpeg') }}" alt="Foto Profil">
            </div>

            <div class="about-content">
                <p class="greeting">Hello, I'm</p>
                <h1>Friska !!</h1>
                <h2>Informatics Student</h2>
                <p>
                    Saya adalah mahasiswa Teknik Informatika yang tertarik
                    dengan AI <i>(Artificial Intelligence)</inline>. Saya suka
                    mempelajari hal baru dan mendengarkan musik serta minum kopi
                    yang menjadi kebiasaan saya sehari-hari.
                </p>

                <a href="#contact" class="button">Contact Me</a>
            </div>
        </section>

        <section id="skills" class="section">
            <div class="section-title">
                <p>What I Know</p>
                <h2>My Skills</h2>
            </div>

            <div class="skills-container">
                <article class="skill-card">
                    <h3>HTML</h3>
                    <p>Membuat struktur dan konten halaman web.</p>
                </article>

                <article class="skill-card">
                    <h3>CSS</h3>
                    <p>Mengatur tampilan, layout, dan responsive website.</p>
                </article>

                <article class="skill-card">
                    <h3>PHP</h3>
                    <p>Mempelajari pengembangan website menggunakan PHP.</p>
                </article>

                <article class="skill-card">
                    <h3>Python</h3>
                    <p>Mengembangkan program dan aplikasi sederhana.</p>
                </article>

                <article class="skill-card">
                    <h3>MySQL</h3>
                    <p>Mengelola dan menyimpan data dalam database.</p>
                </article>
            </div>
        </section>

        <section id="education" class="section">
            <div class="section-title">
                <p>My Background</p>
                <h2>Education</h2>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Tahun</th>
                            <th>Institusi</th>
                            <th>Program Studi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2025 - Sekarang</td>
                            <td>Universitas Paramadina</td>
                            <td>Teknik Informatika</td>
                        </tr>
                        <tr>
                            <td>2022 - 2025</td>
                            <td>SMK Prestasi Prima</td>
                            <td>PPLG</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section id="contact" class="section">
            <div class="section-title">
                <p>Let's Connect</p>
                <h2>Contact Me</h2>
            </div>

            <div class="contact-container">
                <div class="contact-info">
                    <h3>Get in Touch</h3>
                    <p>
                        Jika ingin menghubungi saya, silakan isi form
                        di samping atau gunakan informasi kontak email berikut,
                        thankyouu !!
                    </p>
                    <a href="mailto:friskaaa.ns@gmail.com">friskaaa.ns@gmail.com</a>
                </div>

                <form class="contact-form" action="" method="post">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name"
                           placeholder="Masukkan nama" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           placeholder="Masukkan email" required>

                    <label for="message">Pesan</label>
                    <textarea id="message" name="message" rows="5"
                              placeholder="Tulis pesan..." required></textarea>

                    <button type="submit" class="button">Kirim Pesan</button>
                </form>
            </div>
        </section>
@endsection