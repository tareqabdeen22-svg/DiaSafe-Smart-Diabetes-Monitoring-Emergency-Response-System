        </main>
    </div>
</div>

<footer class="admin-footer">
    <div class="footer-content">
        <p>
            &copy; <?= date('Y') ?> 
            <strong>DiaSafe</strong>. All Rights Reserved.
        </p>
        <small>
            Smart Diabetes Monitoring & Emergency Response System
        </small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script src="assets/js/main.js"></script>

<script>
$(document).ready(function () {
    $('.data-table').DataTable({
        responsive: true,
        pageLength: 10,
        ordering: true,
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            paginate: {
                previous: "Previous",
                next: "Next"
            }
        }
    });
});
</script>

</body>
</html>