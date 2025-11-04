<div>
    @if (session()->has('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit.prevent="login" class="mt-4">
        @csrf

        <div class="form-group mb-3">
            <label for="email">Email address</label>
            <input 
                type="email" 
                class="form-control" 
                id="email" 
                wire:model="email" 
                placeholder="Digite seu email">
            @error('email') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="password">Password</label>
            <input 
                type="password" 
                class="form-control" 
                id="password" 
                wire:model="password" 
                placeholder="Digite sua senha">
            @error('password') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Entrar</button>
    </form>
</div>
