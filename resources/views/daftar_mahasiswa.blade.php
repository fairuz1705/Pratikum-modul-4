<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Daftar Mahasiswa</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		body { padding-top: 56px; }
		.footer { background:#222; color:#ddd; padding:15px 0; }
		.star { color: #f1c40f; margin-left:6px; }
	</style>
</head>
<body>
	<nav class="navbar navbar-dark bg-dark fixed-top">
		<div class="container">
			<a class="navbar-brand" href="#">Daftar Mahasiswa</a>
			<div>
				@auth
					<a class="btn btn-sm btn-outline-light" href="#">Logout</a>
				@endauth
			</div>
		</div>
	</nav>

	<main class="container mt-4">
		<h1 class="mb-3">Daftar Mahasiswa</h1>

		@auth
			<p>Selamat datang, <strong>{{ auth()->user()->name ?? 'admin' }}</strong>! Berikut daftar mahasiswa:</p>

			@if(!empty($mahasiswa) && is_array($mahasiswa))
				<div class="table-responsive">
					<table class="table table-striped align-middle">
						<thead class="table-dark">
							<tr>
								<th>NIM</th>
								<th>Nama</th>
								<th>Program Studi</th>
								<th>SKS</th>
								<th>IPK</th>
								<th>Status</th>
								<th>Kategori</th>
							</tr>
						</thead>
						<tbody>
							@foreach($mahasiswa as $m)
								<tr>
									<td>{{ $m['nim'] ?? '-' }}</td>
									<td>{{ $m['nama'] ?? '-' }} @if(isset($m['nim']) && in_array($m['nim'], ['120221001','120221004'])) <span class="star">★</span> @endif</td>
									<td>{{ $m['prodi'] ?? '-' }}</td>
									<td>{{ $m['sks'] ?? '-' }}</td>
									<td>{{ isset($m['ipk']) ? number_format($m['ipk'], 2) : '-' }}</td>
									<td>
										@if(isset($m['status']) && strtolower($m['status']) == 'lulus')
											<span class="badge bg-success">Lulus</span>
										@else
											<span class="badge bg-danger">Belum Lulus</span>
										@endif
									</td>
									<td>
										@php $kat = strtolower($m['kategori'] ?? ''); @endphp
										@if($kat === 'mahasiswa akhir')
											<span class="badge bg-info text-dark">Mahasiswa Akhir</span>
										@elseif($kat === 'mahasiswa madya')
											<span class="badge bg-primary">Mahasiswa Madya</span>
										@elseif($kat === 'mahasiswa baru')
											<span class="badge bg-secondary">Mahasiswa Baru</span>
										@else
											<span class="badge bg-light text-dark">{{ $m['kategori'] ?? '-' }}</span>
										@endif
									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			@else
				<div class="alert alert-secondary">Tidak ada data mahasiswa untuk ditampilkan.</div>
			@endif

		@endauth

		@guest
			<p>Silakan <a href="{{ route('login') }}">login</a> untuk melihat data.</p>
		@endguest

	</main>

	<footer class="footer mt-4">
		<div class="container text-center small">
			© 2025 Daftar Mahasiswa | Nama: [Isi dengan Nama Anda] | NIM: [Isi dengan NIM Anda]
		</div>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

