<div>
    <div class="card">
        <div class="card-body">
            <form action="#" wire.submit.prevent="store">
                <div>
                <label>nome do produto</label>
                <input type="text" required wire:model="nome">
                </div>

                <div>
                <label>quantidade </label>
                <input type="number" required wire:model="quantidade">
                </div>

                <div>
                <label>materiais</label>
                <input type="text" wire:model="materiais">
                </div>

                <div>
                    <button type="submit" class="btn btn-success">enviar</button>
                </div>

        </form>
        </div>
    </div>
    {{-- The Master doesn't talk, he acts. --}}
</div>
