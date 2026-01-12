<form action="{{ route('topup.process') }}" method="POST">
    @csrf
    <input type="number" name="amount" required>
    <button type="submit">Lanjutkan Pembayaran</button>
</form>