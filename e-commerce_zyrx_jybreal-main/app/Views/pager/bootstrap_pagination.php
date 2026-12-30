<?php
/**
 * Bootstrap 5 Pagination - Layout: Kembali | 1 2 3 | Selanjutnya
 * @var \CodeIgniter\Pager\PagerRenderer $pager
 */
$pager->setSurroundCount(2);
?>

<nav aria-label="Page navigation">
    <ul class="pagination justify-content-between align-items-center mb-0">

        <!-- KEMBALI (Kiri) -->
        <li class="page-item <?= !$pager->hasPreviousPage() ? 'disabled' : '' ?>">
            <?php if ($pager->hasPreviousPage()): ?>
                <a class="page-link text-dark" href="<?= $pager->getPreviousPage() ?>">Kembali</a>
            <?php else: ?>
                <span class="page-link text-muted">Kembali</span>
            <?php endif; ?>
        </li>

        <!-- NOMOR HALAMAN (Tengah) -->
        <div class="d-flex justify-content-center flex-grow-1">
            <ul class="pagination pagination-sm mb-0">
                <?php foreach ($pager->links() as $link): ?>
                    <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                        <a class="page-link text-dark <?= $link['active'] ? 'bg-dark text-white' : '' ?>" 
                           href="<?= $link['uri'] ?>">
                            <?= $link['title'] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- SELANJUTNYA (Kanan) -->
        <li class="page-item <?= !$pager->hasNextPage() ? 'disabled' : '' ?>">
            <?php if ($pager->hasNextPage()): ?>
                <a class="page-link text-dark" href="<?= $pager->getNextPage() ?>">Selanjutnya</a>
            <?php else: ?>
                <span class="page-link text-muted">Selanjutnya</span>
            <?php endif; ?>
        </li>

    </ul>
</nav>
