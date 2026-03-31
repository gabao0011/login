<div>
    <div class="container" style="max-width: 400px;">

        <div class="text-center mb-4 ">
            <h1 class="display-3 fw-bold mb-0">
                <span class="text-primary">G</span><span class="text-light">I</span><span class="text-success">E</span>
            </h1>
            <p class="text-secondary text-uppercase small" style="letter-spacing: 1px;">Gestão de Infraestrutura Esportiva
            </p>
        </div>

        <div class="card bg-secondary bg-opacity-10 border-secondary border-opacity-25 rounded-4 shadow-lg">
            <div class="card-body p-4">

                <h2 class="card-title text-center text-light h5 mb-4">Login</h2>

                @if (session()->has('error'))
                    <div class="alert alert-danger"> {{ session('error') }}</div>
                @endif

                <form wire:submit.prevent='login'>

                    <div class="mb-3">
                        <label class="form-label text-light small">Email</label>
                        <div class="input-group bg-dark bg-opacity-25 rounded border border-secondary border-opacity-50">
                            <span class="input-group-text bg-transparent border-0 text-secondary">
                                <i class="bi bi-person fs-5"></i>
                            </span>
                            <input type="email" id="email" wire:model='email'
                                class="form-control bg-transparent border-0 text-light shadow-none"
                                placeholder="Digite seu email">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-light small">Senha</label>
                        <div class="input-group bg-dark bg-opacity-25 rounded border border-secondary border-opacity-50">
                            <span class="input-group-text bg-transparent border-0 text-secondary">
                                <i class="bi bi-lock fs-5"></i>
                            </span>
                            <input type="password" id="password" wire:model='password'
                                class="form-control bg-transparent border-0 text-light shadow-none"
                                placeholder="Digite sua senha">
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary fw-bold py-2 shadow"
                            style="box-shadow: 0 0 15px rgba(13, 110, 253, 0.6) !important">Entrar</button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="esqueci.html" class="text-secondary small text-decoration-none opacity-85"> Esqueceu a senha?
                        </a>
                    </div>

                </form>

            </div>

        </div>

        <footer class="text-center mb-3 mt-4">
            <p class="text-secondary small opacity-50">
                &copy; 2026 GIE - Todos os direitos reservados
            </p>
        </footer>

    </div>
</div>
