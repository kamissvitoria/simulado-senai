<div class="container mt-5">
    <div class="card p-4 shadow">
        <h2>Bem-vindo, {{ $user->name }}!</h2>
        <p>Você está logado com o e-mail: {{ $user->email }}</p>

        <form wire:submit.prevent="logout" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-danger">
                Sair
            </button>
        </form>
    </div>
</div>
