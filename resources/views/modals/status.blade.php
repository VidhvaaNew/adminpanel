<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="statusForm">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalLabel">Update Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="messageId" id="messageId">
          <div class="mb-3">
            <label>Status</label>
            <select name="status" id="status" class="form-select">
              <option>Attended</option>
              <option>Not Attended</option>
              <option>Not Interested</option>
              <option>Conversion</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Description</label>
            <select name="description" id="descriptionSelect" class="form-select">
              <option value="__new__">+ Add New</option>
              @foreach($descriptions as $desc)
                <option value="{{ $desc->description }}" selected>{{ $desc->description }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary" type="submit">Update</button>
          <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

