

<?php $__env->startSection('title', 'Profil Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Profil Mahasiswa</h3>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <!-- ==================4================== -->
            <!-- Tambahkan foto ke public/images, lalu tentukan pathnya -->
            <img src="<?php echo e(asset('images/' . $mahasiswa->foto)); ?>" alt="Foto Profil" class="img-thumbnail rounded-circle" width="150">
        </div>
        <!-- ==================5================== -->
        <!-- Buat file tampilan yang akan menampilkan data mahasiswa dalam bentuk tabel. -->
        <!-- Gunakan tag <tr>, <th> dan <td> untuk baris dan kolom. -->
        <!-- Contoh: {{ $mahasiswa->nama_kolom }} untuk menampilkan nilai variabel. -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Field</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Nama</strong></td>
                    <td><?php echo e($mahasiswa->nama); ?></td>
                </tr>
                <tr>
                    <td><strong>NIM</strong></td>
                    <td><?php echo e($mahasiswa->nim); ?></td>
                </tr>
                <tr>
                    <td><strong>Email</strong></td>
                    <td><?php echo e($mahasiswa->email); ?></td>
                </tr>
                <tr>
                    <td><strong>Jurusan</strong></td>
                    <td><?php echo e($mahasiswa->jurusan); ?></td>
                </tr>
                <tr>
                    <td><strong>Fakultas</strong></td>
                    <td><?php echo e($mahasiswa->fakultas); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\KULI AH\Semester\Semester 7\Pengembangan Aplikasi Website\Praktikum\Praktikum 03\JURNAL\resources\views/profil.blade.php ENDPATH**/ ?>