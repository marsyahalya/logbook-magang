<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Logbook Magang</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { primaryStart:'#507CFF', primaryEnd:'#FF49DB' }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-primaryStart/10 to-primaryEnd/10">
  <main class="max-w-[1600px] mx-auto p-6 space-y-8">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="p-4 rounded-xl bg-green-100 text-green-800 shadow">✅ <?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="p-4 rounded-xl bg-red-100 text-red-800 shadow">⚠️ <?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <section class="bg-white/90 rounded-2xl shadow p-6 w-full">
      <h2 class="text-xl font-semibold mb-4">
        <?php echo isset($activity) && $activity ? 'Edit Kegiatan' : 'Tambah Kegiatan'; ?>
      </h2>

      <?php
        $action = isset($activity) && $activity
                  ? site_url('logbook/update/'.$activity->id)
                  : site_url('logbook/store');
        echo form_open_multipart($action, ['class'=>'grid md:grid-cols-2 gap-4','autocomplete'=>'off']);
      ?>

        <div>
          <label class="block text-sm font-medium mb-1">Tanggal <span class="text-pink-600">*</span></label>
          <input type="date" name="activity_date"
                 value="<?php echo isset($activity)? html_escape($activity->activity_date):''; ?>"
                 class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-pink-400" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Jam Mulai <span class="text-pink-600">*</span></label>
            <input type="time" name="start_time"
                   value="<?php echo isset($activity)? html_escape($activity->start_time):'08:00'; ?>"
                   class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-pink-400" required>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Jam Berakhir <span class="text-pink-600">*</span></label>
            <input type="time" name="end_time"
                   value="<?php echo isset($activity)? html_escape($activity->end_time):'17:00'; ?>"
                   class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-pink-400" required>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Jenis Kegiatan <span class="text-pink-600">*</span></label>
          <select name="jenis_kegiatan" class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-pink-400" required>
            <?php
              $opsi_jenis = ['Berita Acara Pembimbing','Berita Acara Ujian','Berita Acara Kegiatan'];
              $selected = isset($activity)? $activity->jenis_kegiatan : '';
              foreach ($opsi_jenis as $o) {
                $sel = $selected === $o ? 'selected' : '';
                echo "<option value=\"$o\" $sel>$o</option>";
              }
            ?>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Tipe Penyelenggaraan <span class="text-pink-600">*</span></label>
          <select name="tipe_penyelenggaraan" class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-pink-400" required>
            <?php
              $opsi_tipe = ['Hybrid','Offline','Online'];
              $selected = isset($activity)? $activity->tipe_penyelenggaraan : '';
              foreach ($opsi_tipe as $o) {
                $sel = $selected === $o ? 'selected' : '';
                echo "<option value=\"$o\" $sel>$o</option>";
              }
            ?>
          </select>
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm font-medium mb-1">Lokasi</label>
          <input type="text" name="lokasi" placeholder="Contoh: Kampus, Ruang Rapat A"
                 value="<?php echo isset($activity)? html_escape($activity->lokasi):''; ?>"
                 class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-pink-400">
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm font-medium mb-1">Keterangan</label>
          <textarea name="keterangan" rows="3" placeholder="Tuliskan ringkasan kegiatan"
                    class="w-full border rounded-xl p-2 focus:outline-none focus:ring-2 focus:ring-pink-400"><?php echo isset($activity)? html_escape($activity->keterangan):''; ?></textarea>
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm font-medium mb-1">Bukti Aktivitas</label>
          <input type="file" name="bukti[]" multiple accept=".png,.jpg,.jpeg,.pdf"
                 class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-white file:text-slate-700 file:border file:border-slate-300 hover:file:bg-slate-100" />
          <p class="text-xs text-slate-500 mt-1">Maks 5MB per file.</p>
        </div>

        <div class="md:col-span-2 flex gap-3 pt-2">
          <button type="submit" class="px-5 py-2 rounded-2xl text-white font-medium shadow bg-gradient-to-r from-primaryStart to-primaryEnd hover:opacity-90">
            <?php echo isset($activity) && $activity ? 'Update' : 'Simpan'; ?>
          </button>
          <?php if (isset($activity) && $activity): ?>
            <a href="<?php echo site_url('logbook'); ?>" class="px-5 py-2 rounded-2xl border font-medium">Batal</a>
          <?php endif; ?>
        </div>

      <?php echo form_close(); ?>
    </section>

    <section class="bg-white/90 rounded-2xl shadow p-6">
      <h2 class="text-xl font-semibold mb-4">Daftar Kegiatan</h2>
      <div class="overflow-x-auto">
        <table class="min-w-full border divide-y">
          <thead class="bg-gradient-to-r from-primaryStart/10 to-primaryEnd/10">
            <tr>
              <th class="text-left p-3">Tanggal</th>
              <th class="text-left p-3">Waktu</th>
              <th class="text-left p-3">Jenis</th>
              <th class="text-left p-3">Tipe</th>
              <th class="text-left p-3">Lokasi</th>
              <th class="text-left p-3">Keterangan</th>
              <th class="text-left p-3">Bukti</th>
              <th class="text-left p-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($activities)): foreach ($activities as $row): ?>
              <tr class="border-b hover:bg-slate-50">
                <td class="p-3 align-top"><?php echo html_escape($row->activity_date); ?></td>
                <td class="p-3 align-top">
                  <?php echo html_escape(substr($row->start_time,0,5)).'–'.html_escape(substr($row->end_time,0,5)); ?>
                </td>
                <td class="p-3 align-top"><?php echo html_escape($row->jenis_kegiatan); ?></td>
                <td class="p-3 align-top"><?php echo html_escape($row->tipe_penyelenggaraan); ?></td>
                <td class="p-3 align-top"><?php echo html_escape($row->lokasi); ?></td>
                <td class="p-3 align-top max-w-[24rem] truncate" title="<?php echo html_escape($row->keterangan); ?>">
                  <?php echo html_escape($row->keterangan); ?>
                </td>
                <td class="p-3 align-top space-y-1">
                <?php
                    $files_for = isset($files_map[$row->id]) ? $files_map[$row->id] : [];
                    if (!empty($files_for)):
                        foreach ($files_for as $f):
                            $name = html_escape($f->original_name);
                            $url  = base_url($f->file_path);
                            echo '<div>
                                    <a href="'.$url.'" download="'.$name.'" target="_blank"
                                       class="inline-flex items-center px-3 py-1 rounded-xl bg-gradient-to-r from-primaryStart to-primaryEnd text-white text-xs font-medium shadow hover:opacity-90" title="Download '.$name.'">
                                      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                      </svg>
                                      '.$name.'
                                    </a>
                                  </div>';
                        endforeach;
                    else:
                        echo '<span class="text-red-500 text-xs">Bukti tidak ditemukan</span>';
                    endif;
                ?>
                </td>
                <td class="p-3 align-top space-x-2">
                  <a href="<?php echo site_url('logbook/edit/'.$row->id); ?>"
                     class="inline-block px-3 py-1 rounded-xl text-white bg-gradient-to-r from-primaryStart to-primaryEnd text-sm" title="Edit">
                    <svg xmlns="http://www.w3.org/2000/svg" class="inline w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 3.487a2.25 2.25 0 013.182 3.182l-10.5 10.5a2.25 2.25 0 01-.708.471l-4.5 1.5a.75.75 0 01-.948-.948l1.5-4.5a2.25 2.25 0 01.471-.708l10.5-10.5z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 6.75L17.25 4.5" />
                    </svg>
                  </a>
                  <a href="<?php echo site_url('logbook/delete/'.$row->id); ?>"
                     onclick="return confirm('Hapus kegiatan ini?');"
                     class="inline-block px-3 py-1 rounded-xl border text-sm" title="Delete">
                    <svg xmlns="http://www.w3.org/2000/svg" class="inline w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-7 0h10" />
                    </svg>
                  </a>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="7" class="p-3 text-center text-slate-500">Belum ada data.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <footer class="max-w-6xl mx-auto p-6 text-center text-xs text-slate-500">&copy; <?php echo date('Y'); ?> Logbook Magang</footer>
</body>
</html>