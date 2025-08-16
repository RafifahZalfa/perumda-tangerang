<form action="{{ route('pesan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="name">Nama</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="email">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="subject">Judul Pesan</label>
        <input type="text" name="subject" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="message">Pesan</label>
        <textarea name="message" class="form-control" rows="5" required></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Kirim Pesan</button>
</form>
