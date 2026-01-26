<form action="{{ route('ppm.destroy', $ppm->id) }}" method="POST" class="inline" enctype="multipart/form-data">                             
    <a href="#" data-bs-toggle="modal" data-bs-target="#deleteModal" class="btn btn-danger btn-sm"> supprimer <i class="fas fa-trash-alt"></i></a>
    {{ @method_field('DELETE') }}
      {{ @csrf_field() }}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression <b>{{ $ppm->Intitule }}</b></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Êtes-vous sûr de vouloir supprimer ce PPM ?
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
              <button type="submit" class="btn btn-danger">Supprimer</button>
            </div>
        </div>
        </div>
    </div>
</form>