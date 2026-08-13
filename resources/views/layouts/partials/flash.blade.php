@if (session('success') || session('error') || session('info') || $errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if (session('success'))
                toastr.success(@json(session('success')));
            @endif
            @if (session('error'))
                toastr.error(@json(session('error')));
            @endif
            @if (session('info'))
                toastr.info(@json(session('info')));
            @endif
            @if ($errors->any())
                toastr.error(@json($errors->first()));
            @endif
        });
    </script>
@endif
