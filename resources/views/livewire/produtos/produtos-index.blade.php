<div>
    <div>
        <h4>listando os produtos</h4>
        <div class="">
            <table>
                <thead>
                    <td>
                        <th>#</th>
                        <th>nome produto</th>
                        <th>quantidade</th>
                        <th>materiais</th>
                    </td>
                </thead>
                <tbody>
                    @foreach($produtos as $p)
                    <th>
                        <td>$p->id</td>
                        <td>$p->nome</td>
                        <td>$p->quantidade</td>
                        <td>$p->materiais</td>
                    </th>
                    @endforeach
                </tbody>
            </table>
            <a href="{{ route('produto.cadastrar') }}"><i class="bi bi-plus-square-fill"></i></a>

        </div>
    </div>
    {{-- In work, do what you enjoy. --}}
</div>
