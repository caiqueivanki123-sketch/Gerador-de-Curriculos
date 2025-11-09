<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Currículo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h1 class="card-title mb-0"><i class="bi bi-file-earmark-person"></i> Gerador de Currículo</h1>
                    </div>
                    <div class="card-body">
                        <form id="curriculoForm" action="generate.php" method="POST" novalidate>
                            <h2 class="h4 mb-3">Dados Pessoais</h2>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nome" class="form-label">Nome *</label>
                                    <input type="text" class="form-control" id="nome" name="nome" required>
                                    <div class="invalid-feedback">Nome é obrigatório.</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <div class="invalid-feedback">Email válido é obrigatório.</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="telefone" class="form-label">Telefone *</label>
                                    <input type="text" class="form-control" id="telefone" name="telefone" required>
                                    <div class="invalid-feedback">Telefone é obrigatório.</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="endereco" class="form-label">Endereço *</label>
                                    <input type="text" class="form-control" id="endereco" name="endereco" required>
                                    <div class="invalid-feedback">Endereço é obrigatório.</div>
                                </div>
                            </div>

                            <h2 class="h4 mb-3">Experiências Profissionais</h2>
                            <div id="experiencias">
                                <div class="experiencia border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Empresa</label>
                                            <input type="text" class="form-control" name="empresa[]">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Cargo</label>
                                            <input type="text" class="form-control" name="cargo[]">
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <label class="form-label">Período</label>
                                            <input type="text" class="form-control" name="periodo[]">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger remove"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-success mb-4" id="addExperiencia"><i class="bi bi-plus-circle"></i> Adicionar Experiência</button>

                            <h2 class="h4 mb-3">Educação</h2>
                            <div id="educacao">
                                <div class="educacao border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Instituição</label>
                                            <input type="text" class="form-control" name="instituicao[]">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Curso</label>
                                            <input type="text" class="form-control" name="curso[]">
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <label class="form-label">Ano de Conclusão</label>
                                            <input type="text" class="form-control" name="ano[]">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger remove"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-success mb-4" id="addEducacao"><i class="bi bi-plus-circle"></i> Adicionar Educação</button>

                            <h2 class="h4 mb-3">Habilidades</h2>
                            <div id="habilidades">
                                <div class="habilidade border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-md-11 mb-2">
                                            <label class="form-label">Habilidade</label>
                                            <input type="text" class="form-control" name="habilidade[]">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger remove"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-success mb-4" id="addHabilidade"><i class="bi bi-plus-circle"></i> Adicionar Habilidade</button>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-circle"></i> Gerar e Salvar Currículo</button>
                            </div>
                        </form>
                        <div class="mt-3 text-center">
                            <a href="list.php" class="btn btn-secondary"><i class="bi bi-list"></i> Ver Currículos Salvos</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>