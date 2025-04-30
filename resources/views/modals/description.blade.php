<!-- Add New Description Modal -->
<div class="modal fade" id="newDescriptionModal" tabindex="-1" aria-labelledby="newDescriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Description</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label for="newDescription" class="form-label">Description</label>
        <input type="text" class="form-control" id="newDescription" placeholder="Enter new description...">
        <button class="btn btn-success btn-sm mt-3" id="saveNewDescription">Save</button>

        <hr>
        <button class="btn btn-outline-primary btn-sm" data-bs-target="#manageDescriptionModal" data-bs-toggle="modal" data-bs-dismiss="modal">
          Manage Existing Descriptions
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Manage Existing Descriptions Modal -->
<div class="modal fade" id="manageDescriptionModal" tabindex="-1" aria-labelledby="manageDescriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Manage Existing Descriptions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group" id="descriptionList">
          @foreach($descriptions as $desc)
            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
              <input type="text" class="form-control me-2 mb-2 description-edit-input" value="{{ $desc->description }}" data-id="{{ $desc->id }}">
              <div>
                <button class="btn btn-sm btn-warning update-desc" data-id="{{ $desc->id }}">Update</button>
                <button class="btn btn-sm btn-danger delete-desc" data-id="{{ $desc->id }}">Delete</button>
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Toast Message -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
  <div id="toastMessage" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="toastBody">Success message</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<!-- jQuery and Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  function showToast(message, type = 'success') {
    const toastEl = document.getElementById('toastMessage');
    const toastBody = document.getElementById('toastBody');

    toastBody.textContent = message;
    toastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning');
    toastEl.classList.add('bg-' + type);

    const toast = new bootstrap.Toast(toastEl);
    toast.show();
  }

  $(function () {
    // Add new description
    $('#saveNewDescription').click(function () {
      const desc = $('#newDescription').val();
      if (!desc.trim()) return showToast('Enter a description.', 'warning');

      $.post("{{ url('/crm/enquiry/description/storeUpdate') }}", {
        _token: '{{ csrf_token() }}',
        description: desc
      }, function (res) {
        $('#newDescription').val('');
        showToast(res.message || 'Description added!');
      }).fail(() => showToast('Failed to add.', 'danger'));
    });

    // Update description
    $('.update-desc').click(function () {
      const id = $(this).data('id');
      const value = $(this).closest('li').find('input').val();

      $.post("{{ url('/crm/enquiry/description/storeUpdate') }}", {
        _token: '{{ csrf_token() }}',
        id: id,
        description: value
      }, function (res) {
        showToast(res.message || 'Updated!');
      }).fail(() => showToast('Failed to update.', 'danger'));
    });

    // Delete description
    $('.delete-desc').click(function () {
      const id = $(this).data('id');
      const $listItem = $(this).closest('li');

      if (!confirm('Are you sure to delete?')) return;

      $.post("{{ url('/crm/enquiry/description/delete') }}", {
        _token: '{{ csrf_token() }}',
        id: id
      }, function (res) {
        $listItem.fadeOut(300, function () {
          $(this).remove();
          showToast(res.message || 'Deleted successfully!');
        });
      }).fail(() => showToast('Failed to delete.', 'danger'));
    });
  });
</script>
