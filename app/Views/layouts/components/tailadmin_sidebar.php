<?php
$webData = $web ?? \Config\Services::renderer()->getData()['web'] ?? [];
$sekolahName = $webData['nama_sekolah'] ?? 'Sekolah';
$webLogo = $webData['logo'] ?? ($web_logo ?? null);
$currentUri = trim(uri_string(), '/');

// Determine logo redirection based on current role context
$logoUrl = 'admin/dashboard';
if (strpos($currentUri, 'verifikator') === 0) {
    $logoUrl = 'verifikator/dashboard';
} elseif (strpos($currentUri, 'siswa') === 0) {
    $logoUrl = 'siswa/dashboard';
}

// Extract all menu URLs to find the single most specific match (longest prefix)
$allMenuUrls = [];
foreach ($sidebarMenus ?? [] as $groupItems) {
    foreach ($groupItems as $mItem) {
        if (!empty($mItem['url'])) {
            $allMenuUrls[] = trim($mItem['url'], '/');
        }
    }
}

$activeMenuUrl = null;
$bestMatchLen = -1;

foreach ($allMenuUrls as $menuUrl) {
    $isMatch = false;
    if ($menuUrl === 'admin/dashboard' && ($currentUri === 'admin' || $currentUri === 'admin/dashboard')) {
        $isMatch = true;
    } elseif ($menuUrl === 'verifikator/dashboard' && ($currentUri === 'verifikator' || $currentUri === 'verifikator/dashboard')) {
        $isMatch = true;
    } elseif ($menuUrl === 'siswa/dashboard' && ($currentUri === 'siswa' || $currentUri === 'siswa/dashboard')) {
        $isMatch = true;
    } elseif ($currentUri === $menuUrl || strpos($currentUri, $menuUrl . '/') === 0) {
        $isMatch = true;
    }

    if ($isMatch) {
        $len = strlen($menuUrl);
        if ($len > $bestMatchLen) {
            $bestMatchLen = $len;
            $activeMenuUrl = $menuUrl;
        }
    }
}

// Grup yang boleh di-collapse (accordion). Default: tidak ada.
$collapsibleGroups = $collapsibleGroups ?? [];
$isEmerald = ($sidebarTheme ?? '') === 'emerald' || strpos($currentUri, 'siswa') === 0;
$sidebarUser = $sidebarUser ?? null;

$asideClass = $isEmerald
    ? 'fixed top-0 left-0 z-9999 flex h-screen flex-col overflow-hidden border-r border-emerald-800/40 bg-gradient-to-b from-[#064E3B] via-[#053E2F] to-[#022C22] text-emerald-50 shadow-xl duration-300 ease-in-out dark:border-emerald-950/90 dark:from-[#042F24] dark:via-[#03241C] dark:to-[#021712] lg:static lg:translate-x-0'
    : 'fixed top-0 left-0 z-9999 flex h-screen flex-col overflow-hidden border-r border-gray-200 bg-white duration-300 ease-in-out dark:border-gray-800 dark:bg-gray-900 lg:static lg:translate-x-0';

$headerBorder = $isEmerald ? 'border-b border-white/10' : 'border-b border-gray-100 dark:border-gray-800';
$logoWrapClass = $isEmerald ? 'bg-white/10 ring-1 ring-white/15' : 'bg-gray-50 ring-1 ring-gray-200/80 dark:bg-gray-800 dark:ring-gray-700';
$logoPlaceholderBg = $isEmerald ? 'bg-emerald-500 text-white' : 'bg-brand-500 text-white';
$titleColor = $isEmerald ? 'text-white' : 'text-gray-900 dark:text-white';
$subTitleColor = $isEmerald ? 'text-emerald-200/85' : 'text-gray-500 dark:text-gray-400';
$closeBtnColor = $isEmerald ? 'text-emerald-200 hover:text-white hover:bg-white/10' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-800';
$focusRing = $isEmerald ? 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-300/80' : 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/70';
?>

<aside
  aria-label="Navigasi Utama"
  :class="sidebarToggle ? 'translate-x-0 lg:w-[80px]' : '-translate-x-full lg:w-[272px]'"
  class="<?= $asideClass ?>"
>
  <!-- SIDEBAR HEADER -->
  <div
    :class="sidebarToggle ? 'justify-center px-3' : 'justify-between px-5'"
    class="flex items-center gap-3 py-4 <?= $headerBorder ?> shrink-0"
  >
    <a href="<?= base_url($logoUrl) ?>" class="flex items-center gap-3 overflow-hidden rounded-xl <?= $focusRing ?> cursor-pointer">
      <?php if (!empty($webLogo) && file_exists(FCPATH . 'uploads/logo/' . $webLogo)): ?>
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl p-1 <?= $logoWrapClass ?>">
          <img
            src="<?= base_url('uploads/logo/' . esc($webLogo, 'url')) ?>"
            alt="Logo"
            class="h-full w-full object-contain"
          />
        </div>
      <?php else: ?>
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl <?= $logoPlaceholderBg ?> font-bold text-sm shadow-sm">
          P
        </div>
      <?php endif; ?>

      <div :class="sidebarToggle ? 'lg:hidden' : 'block'" class="flex flex-col min-w-0">
        <span class="text-sm font-bold tracking-tight uppercase leading-tight truncate <?= $titleColor ?>">
          <?= esc($app_alias ?? 'PPDB Online') ?>
        </span>
        <span class="text-[11px] font-medium leading-snug truncate mt-0.5 <?= $subTitleColor ?>">
          <?= esc($sekolahName) ?>
        </span>
      </div>
    </a>

    <!-- Mobile Close Button -->
    <button
      type="button"
      @click.stop="sidebarToggle = false"
      aria-label="Tutup Menu Sidebar"
      class="flex h-8 w-8 items-center justify-center rounded-lg transition-colors lg:hidden cursor-pointer <?= $closeBtnColor ?> <?= $focusRing ?>"
    >
      <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
      </svg>
    </button>
  </div>
  <!-- SIDEBAR HEADER END -->

  <!-- SIDEBAR NAVIGATION -->
  <div class="flex flex-col overflow-y-auto overscroll-contain duration-300 ease-linear no-scrollbar flex-1 py-5">
    <nav class="space-y-5 px-3" aria-label="Menu Sidebar">
      <?php foreach ($sidebarMenus as $groupLabel => $items): ?>
        <?php
          $isCollapsible = ($groupLabel !== 'Dashboard') && in_array($groupLabel, $collapsibleGroups, true);
          $groupKey = 'ssb_' . preg_replace('/[^a-z0-9]+/', '_', strtolower($groupLabel));
          $groupDefaultOpen = true;
          $hasActiveInGroup = false;
          foreach ($items as $gItem) {
              if (trim($gItem['url'] ?? '', '/') === $activeMenuUrl) {
                  $hasActiveInGroup = true;
                  break;
              }
          }
          if ($hasActiveInGroup) {
              $groupDefaultOpen = true;
          }
        ?>
        <div x-data="{ open: (() => { try { const v = localStorage.getItem('<?= $groupKey ?>'); return v === null ? <?= $groupDefaultOpen ? 'true' : 'false' ?> : v === '1'; } catch (e) { return <?= $groupDefaultOpen ? 'true' : 'false' ?>; } })() }">
          <!-- Group Title / Toggle -->
          <?php if ($isCollapsible): ?>
            <button
              type="button"
              @click="open = !open; try { localStorage.setItem('<?= $groupKey ?>', open ? '1' : '0'); } catch (e) {}"
              :disabled="sidebarToggle"
              :aria-expanded="open || sidebarToggle"
              class="mb-2 flex w-full items-center justify-between gap-2 rounded-lg px-2.5 py-1 text-left text-[10px] font-bold tracking-[0.09em] uppercase transition-colors cursor-pointer <?= $focusRing ?> <?= $isEmerald ? ($hasActiveInGroup ? 'text-emerald-200' : 'text-emerald-200/65 hover:text-emerald-100') : ($hasActiveInGroup ? 'text-brand-600 dark:text-brand-400' : 'text-gray-400 hover:text-gray-600 dark:text-gray-500') ?>"
            >
              <span :class="sidebarToggle ? 'lg:hidden' : 'inline'" class="truncate"><?= esc($groupLabel) ?></span>
              <span :class="sidebarToggle ? 'hidden lg:block w-6 mx-auto border-t <?= $isEmerald ? 'border-emerald-300/20' : 'border-gray-200 dark:border-gray-700' ?>' : 'hidden'"></span>
              <span :class="sidebarToggle ? 'lg:hidden' : 'inline-flex'" class="shrink-0 <?= $isEmerald ? 'text-emerald-300/80' : 'text-gray-400' ?>">
                <i class="fas fa-chevron-down text-[10px] transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
              </span>
            </button>
          <?php else: ?>
            <h3
              :class="sidebarToggle ? 'lg:px-0' : 'px-2.5'"
              class="mb-2 text-[10px] font-bold tracking-[0.09em] uppercase <?= $isEmerald ? 'text-emerald-200/75' : 'text-gray-400 dark:text-gray-500' ?>"
            >
              <span :class="sidebarToggle ? 'lg:hidden' : 'inline'"><?= esc($groupLabel) ?></span>
              <span :class="sidebarToggle ? 'hidden lg:block w-6 mx-auto border-t <?= $isEmerald ? 'border-emerald-300/20' : 'border-gray-200 dark:border-gray-700' ?>' : 'hidden'"></span>
            </h3>
          <?php endif; ?>

          <!-- Items List (tetap tampil saat collapsed agar ikon tidak hilang) -->
          <ul <?= $isCollapsible
            ? 'x-show="open || sidebarToggle" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"'
            : '' ?> class="space-y-1">
            <?php foreach ($items as $item): ?>
              <?php
                $itemUrl = trim($item['url'] ?? '', '/');
                $active = ($itemUrl === $activeMenuUrl);
                $badge = $item['badge'] ?? null;
              ?>
              <li>
                <a
                  href="<?= base_url($item['url']) ?>"
                  <?= $active ? 'aria-current="page"' : '' ?>
                  :class="sidebarToggle ? 'lg:justify-center lg:px-2' : 'px-3'"
                  class="group relative flex items-center gap-3 rounded-xl py-2.5 text-[13px] leading-snug tracking-[-0.005em] transition-all duration-150 cursor-pointer <?= $focusRing ?> <?= $active
                    ? ($isEmerald ? 'bg-white/15 text-white border border-emerald-300/25 shadow-sm font-semibold' : 'bg-brand-500 text-white shadow-sm shadow-brand-500/30 font-semibold dark:bg-brand-500 dark:text-white')
                    : ($isEmerald ? 'text-emerald-100/80 font-medium border border-transparent hover:bg-white/8 hover:text-white' : 'text-gray-600 font-medium hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white') ?>"
                  title="<?= esc($item['label']) ?>"
                >
                  <?php if ($active && $isEmerald): ?>
                    <span :class="sidebarToggle ? 'lg:hidden' : 'block'" class="absolute left-0 top-1/2 -translate-y-1/2 h-5 w-1 rounded-r-full bg-emerald-300"></span>
                  <?php endif; ?>

                  <i class="fas fa-<?= $item['icon'] ?> text-[14px] w-4 text-center shrink-0 transition-transform duration-150 group-hover:scale-105 <?= $active ? ($isEmerald ? 'text-emerald-200' : 'text-white') : ($isEmerald ? 'text-emerald-300/80 group-hover:text-white' : 'text-gray-400 group-hover:text-gray-600 dark:text-gray-500 dark:group-hover:text-gray-300') ?>"></i>

                  <span :class="sidebarToggle ? 'lg:hidden' : 'inline'" class="truncate flex-1">
                    <?= esc($item['label']) ?>
                  </span>

                  <?php if (!empty($badge) && $badge > 0): ?>
                    <span
                      :class="sidebarToggle ? 'lg:hidden' : 'inline-flex'"
                      class="ml-auto inline-flex items-center justify-center rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-bold tabular-nums text-white shadow-sm <?= $isEmerald ? 'ring-2 ring-[#053E2F]' : '' ?>"
                    >
                      <?= $badge ?>
                    </span>
                    <span
                      :class="sidebarToggle ? 'hidden lg:block absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-[#053E2F]' : 'hidden'"
                      aria-hidden="true"
                    ></span>
                  <?php endif; ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </nav>
  </div>
  <!-- SIDEBAR NAVIGATION END -->

  <!-- SIDEBAR FOOTER / ROLE OR STUDENT INFO -->
  <div
    :class="sidebarToggle ? 'lg:px-2 lg:py-3' : 'p-3.5'"
    class="shrink-0 <?= $isEmerald ? 'border-t border-white/10' : 'border-t border-gray-100 dark:border-gray-800' ?>"
  >
    <div
      :class="sidebarToggle ? 'lg:justify-center lg:p-2' : 'justify-between p-2.5'"
      class="flex items-center gap-2.5 rounded-xl <?= $isEmerald ? 'bg-black/20 border border-white/10' : 'bg-gray-50 dark:bg-gray-800/60' ?>"
    >
      <?php if (!empty($sidebarUser)): ?>
        <div :class="sidebarToggle ? 'lg:hidden' : 'flex'" class="items-center gap-2.5 min-w-0 flex-1">
          <div class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-emerald-500/25 text-emerald-100 ring-1 ring-emerald-300/35 text-xs font-bold">
            <?php if (!empty($sidebarUser['avatarUrl'])): ?>
              <img src="<?= $sidebarUser['avatarUrl'] ?>" alt="Avatar" class="h-full w-full object-cover">
            <?php else: ?>
              <?= esc(mb_strtoupper(mb_substr(trim((string) ($sidebarUser['nama'] ?? 'S')), 0, 1))) ?>
            <?php endif; ?>
          </div>
          <div class="min-w-0 flex-1">
            <p class="text-xs font-semibold truncate text-white"><?= esc($sidebarUser['nama'] ?? 'Siswa') ?></p>
            <p class="text-[10px] font-mono truncate text-emerald-200/75"><?= esc($sidebarUser['sub'] ?? 'Portal Siswa') ?></p>
          </div>
        </div>
      <?php else: ?>
        <div :class="sidebarToggle ? 'lg:hidden' : 'flex'" class="items-center gap-2.5 overflow-hidden">
          <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg <?= $isEmerald ? 'bg-emerald-500/20 text-emerald-300' : 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400' ?>">
            <i class="fas fa-shield-alt text-xs"></i>
          </div>
          <div class="truncate">
            <p class="text-xs font-semibold truncate <?= $isEmerald ? 'text-white' : 'text-gray-800 dark:text-gray-200' ?>">Sistem PPDB</p>
            <p class="text-[10px] truncate <?= $isEmerald ? 'text-emerald-200/70' : 'text-gray-400 dark:text-gray-500' ?>">Portal Resmi</p>
          </div>
        </div>
      <?php endif; ?>

      <a
        href="<?= base_url('logout') ?>"
        title="Keluar (Logout)"
        aria-label="Keluar (Logout)"
        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition-colors cursor-pointer <?= $focusRing ?> <?= $isEmerald ? 'text-emerald-200/80 hover:bg-rose-500/20 hover:text-rose-200' : 'text-gray-400 hover:bg-red-50 hover:text-red-500 dark:text-gray-500 dark:hover:text-red-400' ?>"
      >
        <i class="fas fa-power-off text-xs"></i>
      </a>
    </div>
  </div>
</aside>
