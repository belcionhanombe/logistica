<?php

use Illuminate\Support\Facades\Route;
use App\Models\Cliente;
use App\Models\pedido;
use App\Models\Tipofile;
use App\Models\tracking_export;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    // pega todos clientes, ordenados pelo mais recente
    $clientes = Cliente::orderBy('id', 'desc')->get();
    // envia para a view "welcome" (ou outra view que desejar)
    return view('welcome', compact('clientes'));
});

// Nao funcional
// Importação
Route::get('/importacao', function () {
    // pega todos clientes, ordenados pelo mais recente
    $clientes = Cliente::orderBy('id', 'desc')->get();
    // envia para a view "welcome" (ou outra view que desejar)
    return view('welcome', compact('clientes'));
})->name('importacao');

Route::get('/pedido', function () {
    return view('pedido');
})->name('pedido');


Route::get('/pedidos-fundos', function () {
    $pedidos = Pedido::orderBy('id', 'desc')->paginate(10);
    return view('listaPedidos', compact('pedidos'));
})->name('pedidos-fundos.index');

Route::delete('/pedidos-fundos/{id}', function ($id) {
    // 🔍 Procurar o pedido
    $pedido = Pedido::find($id);

    if (!$pedido) {
        return redirect()->back()->with('error', '❌ Pedido não encontrado.');
    }
    // 🗑️ Eliminar o registo
    $pedido->delete();

    return redirect()->back()->with('success', '🗑️ Pedido de fundo eliminado com sucesso!');
})->name('pedidos-fundos.destroy');


// Links
Route::get('/links', function () {
    return view('links.index');
})->name('links');

// Ficheiros
Route::get('/ficheiros', function () {
    return view('ficheiros.index');
})->name('ficheiros');

// Admin
Route::get('/admin', function () {
    return view('admin.index');
})->name('admin');

// Logout (exemplo — se usares auth do Laravel)
Route::get('/logout', function () {
    // aqui podes usar Auth::logout();
    return redirect()->route('login');
})->name('logout');


// Submenu Importação
Route::get('/exportacao', function (Request $request) {
    // Campos do formulário
    $dataInicio = $request->input('data_inicio');
    $dataFim    = $request->input('data_fim');
    $cliente    = $request->input('cliente');

    // Escolhe o campo de data para filtrar (ajusta se preferir created_at)
    $campoData = 'vessel_departure_date';

    $q = tracking_export::query();

    // 📅 Filtro por intervalo de datas
    if ($dataInicio && $dataFim) {
        $q->whereBetween($campoData, [$dataInicio, $dataFim]);
    } elseif ($dataInicio) {
        $q->whereDate($campoData, '>=', $dataInicio);
    } elseif ($dataFim) {
        $q->whereDate($campoData, '<=', $dataFim);
    }

    // 👤 Filtro por cliente
    if (!empty($cliente)) {
        $q->where('client', 'like', "%{$cliente}%");
    }

    // Ordenação + paginação (mantém filtros na paginação)
    $trankings = $q->orderBy('id', 'desc')->paginate(25)->appends($request->query());

    return view('tranking', [
        'trankings' => $trankings,
        'filtros'   => [
            'data_inicio' => $dataInicio,
            'data_fim'    => $dataFim,
            'cliente'     => $cliente,
        ],
    ]);
})->name('exportacao');


Route::get('/pedidos-fundos/{id}/edit', function ($id) {
    // 🔍 Buscar o pedido pelo ID
    $pedido = Pedido::find($id);

    if (!$pedido) {
        return redirect()->back()->with('error', '❌ Pedido não encontrado.');
    }
    // 🔁 Retornar view de edição com os dados
    return view('pedidos.edit', compact('pedido'));
})->name('pedidos-fundos');

use App\Models\PedidoFundo;




Route::get('/pedidos-fundos/{id}', function ($id) {
    $pedido = Pedido::findOrFail($id);

    // Renderiza a view 'pedidos.pdf' com os dados do pedido
    $pdf = Pdf::loadView('pdf', compact('pedido'))->setPaper('a4');

    // Mostra no navegador (podes trocar para ->download() se preferir baixar)
    return $pdf->stream('pedido-fundo-'.$pedido->id.'.pdf');
})->name('pedidos-fundos');

Route::get('/importacao/excel', function () {
    // Aqui podes gerar/baixar Excel
})->name('importacao.excel');


Route::get('/exportacao/excel', function () {
    // Aqui podes gerar/baixar Excel
})->name('exportacao.excel'); 

Route::get('/pdf', function () {
    return view("pdf");
})->name('pdf'); 

Route::get('/file', function () {
    // Busca todos os tipos de ficheiro da tabela tipofile
    $tipos = DB::table('tipofile')->orderBy('nome')->get();

    // Retorna a view "file.blade.php" com os tipos
    return view('file', compact('tipos'));
})->name('file');


Route::get('/importacao/pesquisar', function (\Illuminate\Http\Request $request) {
    // A lógica de pesquisa pode ir aqui
    return "Pesquisar por: " . $request->cliente;
})->name('importacao.pesquisar');

Route::get('/exportacao/pesquisar', function (Request $request) {
    $query = tracking_export::query();

    // 📅 Filtrar por intervalo de datas (aqui uso created_at, mas podes trocar por outro campo ex: vessel_departure_date)
    if ($request->filled('data_inicio') && $request->filled('data_fim')) {
        $query->whereBetween('created_at', [$request->data_inicio, $request->data_fim]);
    } elseif ($request->filled('data_inicio')) {
        $query->whereDate('created_at', '>=', $request->data_inicio);
    } elseif ($request->filled('data_fim')) {
        $query->whereDate('created_at', '<=', $request->data_fim);
    }

    // 👤 Filtrar por cliente
    if ($request->filled('cliente')) {
        $query->where('client', 'like', '%' . $request->cliente . '%');
    }

    // 🔎 Executar pesquisa
    $resultados = $query->orderBy('created_at', 'desc')->get();

    // 🔁 Retornar view com resultados
    return view('', [
        'resultados' => $resultados,
        'filtros'    => $request->only(['data_inicio', 'data_fim', 'cliente']),
    ]);
})->name('exportacao.pesquisar');

// Fim nao funcional

Route::get('/importacao/registar', function () {
    return view('registar_importacao');
})->name('importacao.registar');

Route::get('/exportacao/registar', function () {
    return view('registar_exportacao');
})->name('exportacao.registar');


Route::post('/exportacao/store', function (Request $request) {
    // 🔎 Validação dos campos (alinhada ao Model tracking_export)
    $data = $request->validate([
        'job_number'                         => 'required|string|max:100',
        'client'                             => 'required|string|max:255',
        'consignee'                          => 'nullable|string|max:255',
        'booking_number'                     => 'nullable|string|max:100',
        'shipping_line'                      => 'nullable|string|max:255',
        'current_status'                     => 'nullable|string|max:255',
        'vessel_voyage'                      => 'nullable|string|max:255',

        'container_no'                       => 'nullable|string|max:100',
        'container_type'                     => 'nullable|string|max:100',
        'seal'                               => 'nullable|string|max:100',
        'weight'                             => 'nullable|numeric',
        'good_description'                   => 'nullable|string|max:500',
        'border'                             => 'nullable|string|max:100',
        'destination'                        => 'nullable|string|max:100',

        'despachante'                        => 'nullable|string|max:255',
        'stack_order_submited_date'          => 'nullable|date',
        'request_quotation_submited_date'    => 'nullable|date',
        'nde_submited_date'                  => 'nullable|date',
        'truck_gate_in_port'                 => 'nullable|date',
        'vessel_departure_date'              => 'nullable|date',

        'pod_received'                       => 'nullable|string|max:50',  // ajuste se for boolean/data
        'truck_details_received_date'        => 'nullable|date',
        'transporter'                        => 'nullable|string|max:255',
        'driver_name'                        => 'nullable|string|max:255',
        'truck_horse_no'                     => 'nullable|string|max:100',
        'truck_trailer_no'                   => 'nullable|string|max:100',
        'driver_contact'                     => 'nullable|string|max:100',

        'customs_seal_paid_date'             => 'nullable|date',
        'customs_declaration_date'           => 'nullable|date',
        'customs_release_date'               => 'nullable|date',
        'received_pre_alert'                 => 'nullable|date',
        'special_requirement'                => 'nullable|string|max:255',
        'pod_date'                           => 'nullable|date',
        'modified_by'                        => 'nullable|string|max:100',
        'remark'                             => 'nullable|string|max:500',
    ]);

    // 💾 Inserir na BD usando Eloquent (tabela tracking_export)
    tracking_export::create($data);
    return redirect()->back()->with('success', '✅ Exportação registada com sucesso!');
})->name('exportacao.store');



Route::post('/importacao/store', function (Request $request) {
    // 🔎 Validação direta
    $data = $request->validate([
        'client'   => 'required|string|max:255',
        'job_number' => 'required|string|max:100',
        'consignee' => 'nullable|string|max:255',
        'bl_no' => 'nullable|string|max:100',
        'sl' => 'nullable|string|max:100',
        'current_status' => 'nullable|string|max:255',
        'container_no' => 'nullable|string|max:100',
        'container_type' => 'nullable|string|max:100',
        'eta_beira' => 'nullable|date',
        'vessel_voyage' => 'nullable|string|max:255',
        'inv_pl_received' => 'nullable|date',
        'inv_pl_received_date' => 'nullable|date',
        'bl_type_bl' => 'nullable|string|max:100',
        'special_requirement' => 'nullable|string|max:255',
        'weight' => 'nullable|numeric',
        'border' => 'nullable|string|max:100',
        'destination' => 'nullable|string|max:100',
        'shipping_line_received_invoice' => 'nullable|date',
        'shipping_line_paid_invoice' => 'nullable|date',
        'shipping_line_release_date' => 'nullable|date',
        'ata_discharge_beira_port' => 'nullable|date',
        'last_free_day_in_port' => 'nullable|date',
        'demurrage_expired_date' => 'nullable|date',
        'despachante' => 'nullable|string|max:255',
        'customs_seal_paid_date' => 'nullable|date',
        'customs_declaration_date' => 'nullable|date',
        'customs_release_date' => 'nullable|date',
        'truck_details_received_date' => 'nullable|date',
        'loading_docs_delivery_to_transporter_date' => 'nullable|date',
        'transporter' => 'nullable|string|max:255',
        'truck_horse_no' => 'nullable|string|max:100',
        'truck_trailer_no_1' => 'nullable|string|max:100',
        'loading_date' => 'nullable|date',
        'dispatch_from_beira_date' => 'nullable|date',
        'arrive_border_date' => 'nullable|date',
        'left_border_date' => 'nullable|date',
        'arrive_jobsite_date' => 'nullable|date',
        'finish_offloading_date' => 'nullable|date',
        'empty_drop_date' => 'nullable|date',
        'empty_depot' => 'nullable|string|max:255',
        'pod_date' => 'nullable|date',
        'eir_date' => 'nullable|date',
        'modified_by' => 'nullable|string|max:100',
        'remark' => 'nullable|string|max:500',
    ]);

    // 💾 Inserir na BD (tabela "importacoes")
    DB::table('cliente')->insert($data);

    return redirect()->route('importacao.registar')->with('success', '✅ Importação registada com sucesso!');
})->name('importacao.store');



Route::get('/importacao/pesquisar', function (Request $request) {
    $nome        = $request->input('cliente');
    $data_inicio = $request->input('data_inicio');
    $data_fim    = $request->input('data_fim');

    $query = DB::table('cliente'); // 👈 se tua tabela for "importacoes", troca aqui

    // filtro por nome
    if (!empty($nome)) {
        $query->where('client', 'like', '%' . $nome . '%');
    }

    // filtro por intervalo de datas (supondo que usas a coluna "eta_beira" como referência)
    if (!empty($data_inicio) && !empty($data_fim)) {
        $query->whereBetween('eta_beira', [$data_inicio, $data_fim]);
    }

    $clientes = $query->get();

    return view('welcome', compact('clientes', 'nome', 'data_inicio', 'data_fim'));
})->name('importacao.pesquisar');


Route::post('/pedidos-fundos/store', function (Request $request) {
    // 🔎 Validação dos campos
    $data = $request->validate([
        'sector_requisitante' => 'required|string|max:100',
        'fonte_financiamento' => 'required|string|max:100',
        'receitas_proprias'   => 'nullable|string|max:100',
        'data_pedido'         => 'required|date',
        'valor_requisitado'   => 'required|numeric|min:0',
        'valor_extenso'       => 'nullable|string|max:255',
        'descricao'           => 'nullable|string|max:500',
        'cliente'             => 'nullable|string|max:150',
        'requisitante'        => 'nullable|string|max:150',
        'autorizado_por'      => 'nullable|string|max:150',
        'data_requisitado'    => 'nullable|date',
        'data_recebido'       => 'nullable|date',
    ]);

    // 💾 Inserir na BD usando Eloquent (tabela pedidos_fundos)
    pedido::create($data);

    return redirect()->back()->with('success', '✅ Pedido de fundo registado com sucesso!');
})->name('pedidos-fundos.store');


Route::post('/file/store', function (Request $request) {
    // ✅ Só 1 ficheiro e apenas imagens
    $request->validate([
        'tipo_id' => 'required|integer|exists:tipofile,id',
        'file'    => 'required', // 50 MB
        'title' => 'required'
    ]);

    $uploaded = $request->file('file');
    $nomeArmazenado = $request->title;

    // guarda no  isco public (pasta de imagens)
    
    $path = $uploaded->storeAs('uploads/images', $nomeArmazenado, 'public'); // ex: uploads/images/uuid.jpg
    $url = asset('storage/' . $path);
 // ex: /storage/uploads/images/uuid.jpg

    // insert na tabela "file"
    DB::table('file')->insert([
        'nome_armazenado' => $nomeArmazenado,
        'caminho'         => $url,      // guarda a URL pública
        'tipo_id'         => $request->tipo_id,
        'criado_por'      => 'Belcio',  // fixo
        // criado_em / atualizado_em ficam pelos defaults do DB
    ]);

    return back()->with('success', '✅ Ficheiro registado com sucesso!');
})->name('file.store');


Route::get('/lista_files', function (Request $request) {
    // Captura o filtro (opcional)
    $tipo = $request->query('tipo');

    // Base query (com join pra trazer nome do tipo)
    $query = DB::table('file')
        ->leftJoin('tipofile', 'tipofile.id', '=', 'file.tipo_id')
        ->select('file.*', 'tipofile.nome as tipo_nome');

    // Aplica filtro conforme botão clicado
    if ($tipo === 'fotos') {
        $query->where(function ($q) {
            $q->where('tipofile.nome', 'like', '%image%')
              ->orWhere('tipofile.nome', 'like', '%foto%');
        });
    } elseif ($tipo === 'videos') {
        $query->where(function ($q) {
            $q->where('tipofile.nome', 'like', '%video%')
              ->orWhere('tipofile.nome', 'like', '%vídeo%');
        });
    } elseif ($tipo === 'processos') {
        $query->where(function ($q) {
            $q->whereNot('tipofile.nome', 'like', '%image%')
              ->whereNot('tipofile.nome', 'like', '%foto%')
              ->whereNot('tipofile.nome', 'like', '%video%')
              ->whereNot('tipofile.nome', 'like', '%vídeo%');
        });
    }

    // Ordenar por mais recente e paginar
    $files = $query->orderByDesc('file.id')->paginate(10);
    // Retorna a view (resources/views/files/index.blade.php)
    return view('listaFile', compact('files'));
})->name('files.lista');


Route::delete('/files/{id}', function ($id) {
    try {
        // 🔍 Busca o ficheiro na BD
        $file = DB::table('file')->where('id', $id)->first();

        if (!$file) {
            return back()->withErrors(['Ficheiro não encontrado.']);
        }

        // 🔐 Descriptografa o caminho, se estiver cifrado
        try {
            $path = Crypt::decryptString($file->caminho);
        } catch (\Throwable $e) {
            $path = $file->caminho; // já estava em texto normal
        }

        // 🔍 Extrai o caminho relativo (sem domínio)
        $relativePath = str_replace(asset('storage') . '/', '', $path);
        $relativePath = str_replace('/storage/', '', $relativePath);

        // 🗑️ Remove do disco (se existir)
        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }

        // ❌ Remove da base de dados
        DB::table('file')->where('id', $id)->delete();

        return redirect()->route('files.index')->with('success', '🗑️ Ficheiro eliminado com sucesso!');
    } catch (\Throwable $e) {
        report($e);
        return back()->withErrors(['Erro ao eliminar ficheiro: ' . $e->getMessage()]);
    }
})->name('files.destroy');

// Form de login (público)

Route::get('/login', function () {
    return view('login'); 
})->name('login');


Route::post('/login', function (Request $request) {
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);
    $user = DB::table('users')->where('email', $request->email)->first();
    $senhaMd5 = md5($request->password);

    if ($user && hash_equals(strtolower($user->senha), strtolower($senhaMd5))) {
        // autentica no guard padrão
        Auth::loginUsingId($user->id, $request->boolean('remember'));
        // renova o ID da sessão (proteção contra fixation)
        $request->session()->regenerate();
        // 🔐 guarda dados úteis na sessão
        $request->session()->put('user_id', $user->id);
        $request->session()->put('email', $user->email);
        $request->session()->put('nivel', $user->nivel);
        return redirect()->intended('/'); // mantém teu destino
    }
    return back()
        ->withErrors(['email' => 'Credenciais inválidas.'])
        ->onlyInput('email');
})->name('login');

Route::get('/admin', function () {
    return view('admin');  // 🔹 substitui 'admin.index' pelo caminho exato da tua view
})->name('admin');

// Sair (somente autenticado)
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout')->middleware('auth');

Route::post('/licenca/store', function (Request $request) {
    $data = $request->validate([
        'utilizadores_incluidos' => 'required|integer|min:1',
        'validade_fim'           => 'required|date|after_or_equal:validade_inicio',
    ]);

    // 💾 Inserir na tabela `licenca`
    DB::table('licenca')->insert([
        'utilizadores_incluidos' => $data['utilizadores_incluidos'],
        'validade_inicio'        =>now(),
        'validade_fim'           => $data['validade_fim'],
        'criado_em'              => now(),
        'atualizado_em'          => now(),
    ]);

    return redirect()->back()->with('success', '✅ Licença registada com sucesso!');
})->name('licenca.store');