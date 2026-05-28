@extends('layouts.fo')

@section('content')


<div class="container" style="padding: 20px;">
    <h5 style="margin-bottom: 20px; font-weight: bold;">Oferta de Livros para o Verão</h5>

    <a href="{{ route('books.create') }}" class="btn btn-primary" style="margin-bottom: 20px; display: inline-block; background-color: #007bff; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px;">
        + Adicionar Novo Livro
    </a>

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 12px; margin-bottom: 20px; border-radius: 4px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse; margin-top: 10px; font-family: sans-serif;">
        <thead>
            <tr style="background-color: #f2f2f2; border-bottom: 2px solid #ddd; text-align: left;">
                <th style="padding: 12px;">Nome do Livro</th>
                <th style="padding: 12px;">Valor Estimado</th>
                <th style="padding: 12px;">Valor Pago</th>
                <th style="padding: 12px;">Diferença</th>
                <th style="padding: 12px;">Utilizador (Destinatário)</th>
                <th style="padding: 12px; text-align: center;">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($booksFromDb as $book)
                @php
                    // Lógica da diferença exigida pelo enunciado
                    $temPrecoPago = !is_null($book->paid_price);
                    $diferenca = $temPrecoPago ? ($book->estimated_price - $book->paid_price) : null;
                @endphp
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px;">{{ $book->name }}</td>
                    <td style="padding: 12px;">{{ number_format($book->estimated_price, 2) }}€</td>
                    <td style="padding: 12px;">
                        {{ $temPrecoPago ? number_format($book->paid_price, 2) . '€' : '---' }}
                    </td>
                    <td style="padding: 12px; font-weight: bold;">
                        @if(!is_null($diferenca))
                            <span style="color: {{ $diferenca >= 0 ? '#28a745' : '#dc3545' }}">
                                {{ number_format($diferenca, 2) }}€
                            </span>
                        @else
                            <em style="color: #6c757d; font-weight: normal;">Pendente</em>
                        @endif
                    </td>
                    <td style="padding: 12px;">{{ $book->user_name }}</td>
                    
                    <td style="padding: 12px; text-align: center; white-space: nowrap;">
                        <a href="{{ route('books.edit', $book->id) }}" 
                           style="display: inline-block; background-color: #007bff; color: white; padding: 6px 14px; text-decoration: none; border-radius: 4px; font-size: 14px; font-weight: bold; margin-right: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                           Editar
                        </a>
                        
                        <a href="{{ route('books.destroy', $book->id) }}" 
                           onclick="return confirm('Tem a certeza?')" 
                           style="display: inline-block; background-color: #dc3545; color: white; padding: 6px 14px; text-decoration: none; border-radius: 4px; font-size: 14px; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                           Apagar
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: #6c757d;">
                        Nenhum livro registado para o verão.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection