<?php
// rota raiz que retorna uma view
// default do projeto
Route::get('/', function () {
return view("welcome");
});
// rota que retorna uma ola
Route::get('/olamundo', function () {
return "ola mundo";
});
// rota GET que retorna uma msg com parâmetro
// não obrigatorio
Route::get('/faleconosco/{id?}',
function ($id = null)
{ return "recebi o valor = $id"; }
);
// rota POST chamada de um form,
// com função ‘dd’
Route::post('/contato', function () {
dd($_POST);
});

?>

<form action='/contato' method='post'>
{{ csrf_field() }}
<!-- cria um input oculto com token -->
<input type='text' name='nome' value=
''>
<input type='password' name='senha' value=
''>

<input type='submit' value='ok'>
</form>