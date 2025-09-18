<div class="modal fade" id="checkInModal" tabindex="-1" aria-labelledby="checkInModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="padding: 20px; max-width: 500px; margin: auto;">
            <div class="modal-header" style="border-bottom: none;">
                <h5 class="modal-title" id="checkInModalLabel" style="font-weight: bold; font-size: 1.5rem;">Check In Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <form action="<?php echo e(route('dashboard.checkin.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div style="display: flex; gap: 20px;">
                        <div style="flex: 1;">
                            <div class="mb-3">
                                <label for="date" class="form-label" style="font-weight: bold;">Tanggal :</label>
                                <input type="date" class="form-control" id="date" name="date" style="border-radius: 10px; background-color: #e3f2fd; padding: 10px;" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="time" class="form-label" style="font-weight: bold;">Waktu :</label>
                                <input type="time" class="form-control" id="time" name="time" style="border-radius: 10px; background-color: #e3f2fd; padding: 10px;" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="attendance" class="form-label" style="font-weight: bold;">Kehadiran :</label>
                                <select class="form-control" id="attendance" name="attendance" style="border-radius: 10px; background-color: #e3f2fd; padding: 10px;" required>
                                    <option value="" disabled selected>Pilih Kehadiran</option>
                                    <option value="WFO">WFO</option>
                                    <option value="WFH">WFH</option>
                                    <option value="SAKIT">SAKIT</option>
                                    <option value="IZIN">IZIN</option>
                                    <option value="CUTI">CUTI</option>
                                    <option value="DINAS">DINAS</option>
                                </select>
                            </div>
                        </div>
                        <div style="flex: 0 0 100px; display: flex; justify-content: center; align-items: center; flex-direction: column; gap: 10px;">
                            <label for="evidence" class="btn btn-warning" style="background-color: #ffeb3b; border-radius: 50%; width: 60px; height: 60px; border: none;">
                                <i class="bi bi-camera" style="font-size: 24px;"></i>
                            </label>
                            <input type="file" id="evidence" name="evidence" accept="image/*" capture="environment" style="display: none;" onchange="handleFileSelect(event)">
                            <span style="font-size: 0.9rem;">Add Photo</span>
                            <img id="evidencePreview" style="max-width: 80px; max-height: 80px; display: none; border-radius: 10px;" />
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: none; justify-content: flex-end; padding-top: 20px;">
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px; padding: 10px 20px;">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function handleFileSelect(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('evidencePreview');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Get current date and time
        const now = new Date();
        const dateString = now.toISOString().split('T')[0]; // YYYY-MM-DD format
        const timeString = now.toTimeString().split(' ')[0].slice(0, 5); // HH:MM format

        // Set the date and time fields
        document.getElementById('date').value = dateString;
        document.getElementById('time').value = timeString;
    });
</script>
<?php /**PATH C:\Users\Acer1\kuanta-journalku\kuanta-journalku\resources\views/dashboard/checkin.blade.php ENDPATH**/ ?>