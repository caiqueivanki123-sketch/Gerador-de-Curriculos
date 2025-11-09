$(document).ready(function() {
    
    $('#curriculoForm').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });

    
    $('#addExperiencia').click(function() {
        $('#experiencias').append(`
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
        `);
    });

    
    $('#addEducacao').click(function() {
        $('#educacao').append(`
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
        `);
    });

    
    $('#addHabilidade').click(function() {
        $('#habilidades').append(`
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
        `);
    });

    
    $(document).on('click', '.remove', function() {
        $(this).closest('.experiencia, .educacao, .habilidade').remove();
    });
});