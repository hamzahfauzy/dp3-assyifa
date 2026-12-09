<?php get_header() ?>
<style>
table td img {
    max-width:150px;
}
</style>
<div class="card">
    <div class="card-header d-flex flex-grow-1 align-items-center">
        <p class="h4 m-0"><?php get_title() ?> - <?=$user->name?></p>
    </div>
    <div class="card-body">
        <div class="table-responsive table-hover table-sales">
            <?php if(!isset($_GET['year'])): ?>
            <table class="table table-bordered datatable-crud" style="width:100%">
                <thead>
                    <tr>
                        <th width="20px">#</th>
                        <th>Tahun</th>
                        <th class="text-right">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; for($t=date('Y');$t>=2020;$t--): ?>
                    <tr>
                        <td><?=$no++?></td>
                        <td><?=$t?></td>
                        <td>
                            <a href="<?= routeTo('assessment/iku/detail', ['user_id' => $user->id, 'year' => $t ]) ?>" class="btn btn-sm btn-primary">Lihat</a>
                        </td>
                    </tr>
                    <?php endfor ?>

                    <?php if(empty($records)): ?>
                    <tr>
                        <td colspan="3" class="text-center"><i>Tidak ada Data</i></td>
                    </tr>
                    <?php endif ?>
                </tbody>
            </table>
            <?php else: ?>
            <table class="table table-bordered datatable-crud" style="width:100%">
                <thead>
                    <tr>
                        <th width="20px">#</th>
                        <th>Bulan</th>
                        <th class="text-right">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($records as $index => $record): ?>
                    <tr>
                        <td><?=$index+1?></td>
                        <td><?=$record?></td>
                        <td>
                            <a href="<?= routeTo('crud/index', ['table' => 'assessment_evaluations', 'filter' => ['user_id' => $user->id], 'month' => $index+1, 'year'=>$_GET['year'] ]) ?>" class="btn btn-sm btn-primary">Lihat</a>
                        </td>
                    </tr>
                    <?php endforeach ?>

                    <?php if(empty($records)): ?>
                    <tr>
                        <td colspan="3" class="text-center"><i>Tidak ada Data</i></td>
                    </tr>
                    <?php endif ?>
                </tbody>
            </table>
            <?php endif ?>
        </div>
    </div>
</div>
<?php get_footer() ?>
