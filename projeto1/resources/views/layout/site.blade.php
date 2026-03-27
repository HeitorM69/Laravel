@include("layout._cabecalho")
@yield("conteudo")
@include("layout._rodape")
<table border=1>
    @foreach($contatos as $contato)
    <tr>
        <td>{{ $contato['nome'] }}</td>
        <td>{{ $contato['cel'] }}</td>
    <tr>
    @endforeach
</table>
@endsection
