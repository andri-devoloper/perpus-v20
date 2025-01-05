@extends('layouts.main')
@section('title', 'Pengunjung')

@section('conten')
    <section class="page-banner services-banner">
        <div class="container">
            <div class="banner-header">
                <h2>Formulir Kunjungan Perpustakaan</h2>
                <span class="underline center"></span>
                <p class="lead">Melangkah ke dunia pengetahuan tanpa batas, mari tinggalkan jejak kunjungan Anda di sini.
                </p>
            </div>
            <div class="breadcrumb">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Pengunjung</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="btn-navigation">
        <div class="btn-conten">
            <button id="scanButton" class="active">Form</button>
        </div>
        <div class="btn-conten">
            <button id="formButton">Scan</button>
        </div>
    </div>

    <div id="content" class="site-content">
        <div id="primary" class="content-area">
            <main id="main" class="site-main">
                <div class="signin-main">
                    <div class="container">
                        <div class="woocommerce">
                            <div id="scanContent" class="woocommerce-login">
                                <div class="company-info signin-register">
                                    <div class="col-md-5 col-md-offset-1 border-dark-left">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="company-detail bg-dark margin-left"
                                                    style="padding-bottom: 8.4rem">
                                                    <div class="signin-head">
                                                        <h2>QR Code Pengunung</h2>
                                                        <span class="underline left"></span>
                                                    </div>
                                                    <div class="row mb-10">
                                                        <div class="col-md-6">
                                                            <div id="qrcode" style="margin-right: 20px;"></div>
                                                        </div>
                                                        <div class="col-md-6" style="color: white;">
                                                            <h6>Perhatian:</h6>
                                                            <p>- Pastikan data yang diisi benar.</p>
                                                            <p>- QR code ini hanya untuk satu kali akses.</p>
                                                            <h6>Pelanggaran:</h6>
                                                            <p>- Jangan gunakan QR code untuk tujuan tidak sah.</p>
                                                            <p>- Penyalahgunaan akan dikenakan sanksi.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5 border-dark new-user">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="company-detail new-account bg-light margin-right">
                                                    <div class="new-user-head mb-10">
                                                        <h2>From Pengunjung</h2>
                                                        <span class="underline left"></span>
                                                    </div>
                                                    <form class="row gy-3 md-4 needs-validation"
                                                        action="{{ route('create.pengunjung') }}" method="POST" novalidate>
                                                        @csrf
                                                        <!-- First Name -->
                                                        <div class="col-md-12">
                                                            <label class="form-label">First Name</label>
                                                            <div class="icon-field has-validation">

                                                                <input type="text" name="first_name" class="form-control"
                                                                    placeholder="Enter First Name" required />

                                                            </div>
                                                        </div>

                                                        <!-- Hari & Tgl -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Hari & Tanggal</label>
                                                            <div class="icon-field has-validation">

                                                                <input type="text" id="date-time" name="date_time"
                                                                    class="form-control" placeholder="Hari, Tanggal, Waktu"
                                                                    readonly required />

                                                            </div>
                                                        </div>

                                                        <!-- Kelas -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Kelas</label>
                                                            <div class="icon-field has-validation">

                                                                <input type="text" id="kelas-input" name="kelas"
                                                                    class="form-control"
                                                                    placeholder="Masukkan Kelas (contoh: 1.1)" required />

                                                            </div>
                                                        </div>

                                                        <!-- Keperluan -->
                                                        <div class="col-md-12">
                                                            <label class="form-label">Keperluan</label>
                                                            <div class="icon-field has-validation">

                                                                <textarea name="keperluan" class="form-control" rows="4" cols="50" placeholder="Enter a description..."
                                                                    required></textarea>

                                                            </div>
                                                        </div>

                                                        <!-- Submit Button -->
                                                        <div class="col-md-12" style="margin-top: 1rem;">
                                                            <button class="btn btn-primary-600" type="submit">
                                                                Submit form
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="formContent" style="display: none;" class="woocommerce-login">
                                <div class="company-info signin-register">
                                    <h1>Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur aspernatur
                                        mollitia necessitatibus recusandae architecto, eum voluptate accusamus dolorem,
                                        soluta dicta tempora temporibus, repudiandae cum sed et id eligendi asperiores
                                        nobis esse. Nesciunt est voluptatibus ipsam velit, porro quo totam rerum,
                                        soluta, magni in quos dignissimos blanditiis! Earum, est qui adipisci eos
                                        voluptate illo cumque rem eveniet! Iste cumque iusto odit velit animi nihil
                                        omnis repellendus eum ratione sunt, corporis culpa possimus quasi, dolorum,
                                        doloribus rem in voluptatum officiis nemo amet ipsam id esse unde. Repudiandae
                                        eaque nesciunt ea ratione fugiat corrupti quam illo autem commodi. Maiores dolor
                                        incidunt ipsum minima, excepturi atque, quam perferendis doloribus ratione
                                        quisquam praesentium, consectetur tempore? Ratione numquam beatae amet tempora
                                        corrupti molestiae voluptatem dolorum, illum exercitationem?</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="site-content">
        <main id="main" class="site-main">
            <div class="books-full-width">
                <div class="container">
                    <div class="new-user-head mb-10">
                        <h2 style="color: black;">Keluar</h2>
                        <span class="underline left"></span>
                    </div>
                    <form id="searchForm" class="mb-4 position-relative">
                        <div class="cutom-grub input-group">
                            <div class="posisi-input-clear" style="flex-grow: 1;">
                                <input type="text" name="search" id="searchInput" class="form-control input-clear"
                                    placeholder="Cari nama..." autocomplete="off">
                                <!-- Tombol clear -->
                                <span id="clearInput" class="clear-icon">
                                    &#x2716;
                                </span>
                            </div>
                            <button type="submit" class="btn btn-primary ml-2">Cari</button>
                        </div>
                    </form>


                    <div id="tableContainer">
                        @include('treker-table', ['pengunjung' => $pengunjung])
                    </div>
                </div>
            </div>
        </main>
    </div>


@endsection
