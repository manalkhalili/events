<div id="addEventModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Event</h2>
            <a href="#" class="close-btn">&times;</a>
        </div>
        <form action="{{ route('events.store') }}" method="POST" class="modal-form">
            @csrf
            <div class="form-group">
                <input type="text" name="name" placeholder="Event Name" required>
            </div>
            <div class="form-group">
                <input type="text" name="category" placeholder="Category" required>
            </div>
            <div class="form-group">
                <input type="datetime-local" name="date" required>
            </div>
            <div class="form-group">
                <input type="text" name="location" placeholder="Location" required>
            </div>
            <div class="form-group">
                <textarea name="description" placeholder="Event Description..." rows="4" required></textarea>
            </div>
            <button type="submit" class="btn-submit">Save Event</button>
        </form>
    </div>
</div>
