<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 14px; border: none; overflow: hidden;">
            <div class="modal-body text-center py-4 px-4">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: rgba(224,64,90,.12); display: flex; align-items: center; justify-content: center; margin: 0 auto 14px;">
                    <i class="fas fa-trash" style="color: #e0405a; font-size: 20px;"></i>
                </div>
                <h5 style="font-weight: 700; margin-bottom: 6px;">Ynanýarsyňyzmy?</h5>
                <p class="text-muted mb-4" style="font-size: 13.5px;">
                    Munı pozmak isleýändigiňize ynanýarsyňyzmy? Bu hereketi yzyna gaýtaryp bolmaz.
                </p>
                <div class="d-flex justify-content-center" style="gap: 10px;">
                    <button type="button" class="btn btn-ghost" data-dismiss="modal">Ýok</button>
                    <form id="confirmDeleteForm" method="post" style="margin: 0;">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger">Hawa, poz</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@once
    @push('page_scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var form = document.getElementById('confirmDeleteForm');
                document.addEventListener('click', function (e) {
                    var trigger = e.target.closest('[data-confirm-delete]');
                    if (!trigger) return;
                    e.preventDefault();
                    form.setAttribute('action', trigger.getAttribute('data-action-url'));
                    $('#confirmDeleteModal').modal('show');
                });
            });
        </script>
    @endpush
@endonce
