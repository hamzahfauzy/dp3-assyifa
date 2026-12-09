<style>
    body {font-family: arial;}
    table * { font-size:12px; }
table td img {
    max-width:150px;
}
table td {
    padding: 2px !important;
}
.section-number {
    min-width: 35px !important;
    text-align: center;
    vertical-align:top;
}
.text-center {
    text-align:center;
}
.align-middle {
    vertical-align:middle;
}
.pe-3 {
    padding-right:1rem;
}
.wrapper {
    max-width: 1000px;
    width: 100%;
    margin:auto;
}
.m-0 {margin:0;}
@media print
{    
    .no-print, .no-print *
    {
        display: none !important;
    }
}
</style>
<div class="wrapper">
    <center>
        <img src="https://asesmen.newbiehost.web.id/storage/1762936122-Logo%20STIKes%20As%20Syifa.png" alt="" width="75px">
        <h2 class="m-0">R &nbsp;&nbsp;A &nbsp;&nbsp;H &nbsp;&nbsp;A &nbsp;&nbsp;S &nbsp;&nbsp;I &nbsp;&nbsp;A</h2>
        <h3 class="m-0">DAFTAR PENILAIAN PELAKSANAAN PEKERJAAN</h3>
        <h3 class="m-0">DOSEN TETAP YAYASAN</h3><br>
        <div style="display:flex;justify-content:space-between;align-items:end;font-size:12px;">
            <p class="m-0">Sekolah Tinggi Ilmu Kesehatan As Syifa Kisaran</p>
            <p class="m-0" style="text-align:right">
                JANGKA WAKTU PENILAIAN<br>
                <?=$period->name?>
            </p>
        </div>
    </center>
    <table border="1" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td rowspan="11" class="section-number">1</td>
            <td colspan="4"><b>YANG DINILAI</b></td>
        </tr>
        <tr>
            <td>a. Nama</td>
            <td colspan="3"><b><?=$user->name?></b></td>
        </tr>
        <tr>
            <td>b. NIDN</td>
            <td colspan="3"><?=$user->profile?->NIDN?></td>
        </tr>
        <tr>
            <td>c. Pangkat, Golongan ruang</td>
            <td colspan="3"><?=$user->profile?->pangkat?>, <?=$user->profile?->golongan?></td>
        </tr>
        <tr>
            <td>d. Jabatan</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Struktural</td>
            <td colspan="3"><?=$user->profile?->jab_struktural?></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Akademik</td>
            <td colspan="3"><?=$user->profile?->jab_akademik?></td>
        </tr>
        <tr>
            <td>e. Unit Kerja</td>
            <td colspan="7"></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Perguruan Tinggi</td>
            <td colspan="3"><?=$user->profile?->perguruan_tinggi?></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Fakultas</td>
            <td colspan="3"><?=$user->profile?->fakultas?></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Program Studi</td>
            <td colspan="3"><?=$user->profile?->program_studi?></td>
        </tr>
    
        <?php foreach($records as $index => $record): ?>
        <tr>
            <td rowspan="11" class="section-number"><?=$index+2?></td>
            <td colspan="4"><b><?=strtoupper($record->record_type)?> PENILAI</b></td>
        </tr>
        <tr>
            <td>a. Nama</td>
            <td colspan="3"><b><?= $record->assessor->name ?></b></td>
        </tr>
        <tr>
            <td>b. NIDN</td>
            <td colspan="3"><?=$record->assessor->profile?->NIDN?></td>
        </tr>
        <tr>
            <td>c. Pangkat, Golongan ruang</td>
            <td colspan="3"><?=$record->assessor->profile?->pangkat?>, <?=$record->assessor->profile?->golongan?></td>
        </tr>
        <tr>
            <td>d. Jabatan</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Struktural</td>
            <td colspan="3"><?=$record->assessor->profile?->jab_struktural?></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Akademik</td>
            <td colspan="3"><?=$record->assessor->profile?->jab_akademik?></td>
        </tr>
        <tr>
            <td>e. Unit Kerja</td>
            <td colspan="7"></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Perguruan Tinggi</td>
            <td colspan="3"><?=$record->assessor->profile?->perguruan_tinggi?></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Fakultas</td>
            <td colspan="3"><?=$record->assessor->profile?->fakultas?></td>
        </tr>
        <tr>
            <td><span class="pe-3"></span> - Program Studi</td>
            <td colspan="3"><?=$record->assessor->profile?->program_studi?></td>
        </tr>
        <?php endforeach ?>
    
        <tr>
            <td rowspan="<?=5+count($categories)?>" class="section-number"><?= count($records)+2 ?></td>
            <td><b>PENILAIAN</b></td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td rowspan="2" class="text-center align-middle"><b>UNSUR YANG DINILAI</b></td>
            <td colspan="2" class="text-center"><b>NILAI</b></td>
            <td rowspan="2" class="text-center align-middle"><b>KETERANGAN</b></td>
        </tr>
        <tr>
            <td class="text-center" width="170px"><b>ANGKA</b></td>
            <td class="text-center" width="170px"><b>SEBUTAN</b></td>
        </tr>
        <?php 
        $jumlah = 0;
        foreach($categories as $category): 
            $jumlah+=$finalReport[$category->id];
        ?>
        <tr>
            <td><?=ucwords(strtolower($category->name))?></td>
            <td class="text-center"><?=$finalReport[$category->id]?></td>
            <!-- <td class="text-center"><?=ucwords(terbilang($finalReport[$category->id]))?></td> -->
            <td class="text-center"><?=$weights[$category->id]?></td>
            <td></td>
        </tr>
        <?php endforeach ?>
        <tr>
            <td>JUMLAH</td>
            <td class="text-center"><?=$jumlah?></td>
            <!-- <td><?=ucwords(terbilang($jumlah))?></td> -->
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>RATA-RATA</td>
            <td class="text-center"><?=$jumlah/count($categories)?></td>
            <!-- <td><?=ucwords(terbilang($jumlah/count($categories)))?></td> -->
            <td class="text-center"><?= $avg_weight ?></td>
            <td></td>
        </tr>
    </table>
</div>
<script>
    window.print()
</script>