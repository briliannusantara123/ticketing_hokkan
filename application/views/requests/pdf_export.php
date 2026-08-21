<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>HARDWARE & SOFTWARE REQUEST/REPAIR FORM - <?= html_escape($request->request_no); ?></title>
  <style>
    @page {
      size: A4 portrait;
      margin: 10mm;
    }
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 11px;
      color: #000;
      line-height: 1.2;
      background-color: #fff;
      margin: 0;
      padding: 0;
    }
    .no-print {
      margin: 15px;
      text-align: right;
    }
    .btn-print {
      background-color: #1e3a8a;
      color: #fff;
      padding: 8px 16px;
      font-weight: bold;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 12px;
    }
    .form-container {
      width: 100%;
      max-width: 800px;
      margin: 0 auto;
      border: 1px solid #000;
      padding: 1px;
    }
    .logo-container {
      padding: 5px 10px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .logo-image {
      width: 220px;
      height: auto;
      display: block;
    }
    .logo-text {
      font-size: 22px;
      font-weight: 900;
      font-style: italic;
      color: #0284c7;
      font-family: 'Georgia', serif;
    }
    .logo-subtext {
      font-size: 22px;
      font-weight: 900;
      font-style: italic;
      color: #1e3a8a;
    }
    
    .header-banner {
      background-color: #1d4ed8;
      color: #ffffff;
      text-align: center;
      padding: 6px 4px;
      font-weight: bold;
      border-top: 1px solid #000;
      border-bottom: 1px solid #000;
    }
    .header-banner-title {
      font-size: 13px;
      letter-spacing: 0.5px;
    }
    .header-banner-subtitle {
      font-size: 10px;
      font-weight: normal;
      margin-top: 1px;
    }

    table.grid-table {
      width: 100%;
      border-collapse: collapse;
    }
    table.grid-table td, table.grid-table th {
      border: 1px solid #000;
      padding: 4px 6px;
      vertical-align: top;
    }
    
    .label-cell {
      font-weight: bold;
      background-color: #ffffff;
    }
    .sublabel {
      font-size: 8px;
      color: #444;
      font-weight: normal;
      display: block;
    }

    /* Checkbox matrix styling */
    .matrix-col {
      width: 20%;
      font-size: 9px;
    }
    .matrix-title {
      font-weight: bold;
      border-bottom: 1px solid #000;
      padding-bottom: 3px;
      margin-bottom: 4px;
    }
    .checkbox-item {
      margin-bottom: 2px;
      white-space: nowrap;
    }
    .box-check {
      display: inline-block;
      width: 11px;
      height: 11px;
      border: 1px solid #000;
      text-align: center;
      line-height: 10px;
      font-size: 9px;
      font-weight: bold;
      margin-right: 3px;
    }

    .section-header {
      background-color: #1d4ed8;
      color: #fff;
      font-weight: bold;
      font-size: 10px;
      padding: 4px 6px;
      border: 1px solid #000;
      border-bottom: none;
      margin-top: 0;
    }

    .signature-box {
      height: 45px;
      vertical-align: bottom !important;
      text-align: center;
    }

    .footer-note {
      font-size: 9px;
      margin-top: 5px;
      font-style: italic;
    }

    @media print {
      .no-print { display: none; }
      body { margin: 0; }
      .form-container { border: none; }
    }
  </style>
</head>
<body>

  <div class="no-print">
    <button class="btn-print" onclick="window.print();">
      🖨️ Cetak / Save to PDF
    </button>
  </div>

  <div class="form-container">
    
    <!-- Logo Header -->
    <div class="logo-container">
      <img src="<?= base_url('assets/img/logohokkan.png'); ?>" alt="Logo Hokkan" class="logo-image">
      <!-- <div>
        <span class="logo-text">Hokkan</span><span class="logo-subtext">Deltapack</span>
      </div> -->
    </div>

    <!-- Header Blue Banner -->
    <div class="header-banner">
      <div class="header-banner-title">HARDWARE & SOFTWARE REQUEST/REPAIR FORM</div>
      <div class="header-banner-subtitle">(Form Request/Perbaikan Hardware & Software)</div>
    </div>

    <!-- Main Form Fields Grid -->
    <table class="grid-table">
      <tr>
        <td width="15%" class="label-cell">
          Requestor*
          <span class="sublabel">(Pemohon)</span>
        </td>
        <td width="30%"><?= html_escape($request->requestor_name); ?></td>
        <td width="10%" class="label-cell">
          NIK*
          <span class="sublabel">(NIK Pemohon)</span>
        </td>
        <td width="18%"><?= html_escape($request->requestor_nik ? $request->requestor_nik : '-'); ?></td>
        <td width="12%" class="label-cell">
          Reg. No <span class="sublabel">(Filled by IT)</span>
        </td>
        <td width="15%" class="font-weight-bold"><?= html_escape($request->register_no); ?></td>
      </tr>

      <tr>
        <td class="label-cell">
          Request Date *
          <span class="sublabel">(Tgl Request)</span>
        </td>
        <td><?= date('d F Y', strtotime($request->created_at)); ?></td>
        <td class="label-cell">
          Department*
          <span class="sublabel">(Departemen)</span>
        </td>
        <td><?= html_escape($request->department_name); ?></td>
        <td class="label-cell">
          Priority <span class="sublabel">(Filled by IT)</span>
        </td>
        <td><strong><?= html_escape($request->priority_name); ?></strong></td>
      </tr>

      <tr>
        <td class="label-cell">
          Subject *
          <span class="sublabel">(Subjek)</span>
        </td>
        <td colspan="5" class="font-weight-bold"><?= html_escape($request->subject); ?></td>
      </tr>

      <!-- Checkbox Matrix Row -->
<tr>

    <td class="label-cell">
        Request Item
        <span class="sublabel">(Depan oleh IT/THO)</span>
    </td>

    <td colspan="5" style="padding: 0;">

        <?php

        // =====================================================
        // DEFAULT STATUS CHECKBOX
        // =====================================================

        $software = false;
        $software_dev = false;
        $software_change = false;
        $software_install = false;
        $software_update = false;
        $software_trouble = false;

        $hardware = false;
        $hardware_purchase = false;
        $hardware_repair = false;
        $hardware_disposal = false;

        $data_type = false;
        $data_register = false;
        $data_update = false;
        $data_delete = false;

        $user_setting = false;
        $user_register = false;
        $user_update = false;
        $user_delete = false;

        $other = false;
        $network_setting = false;
        $integration = false;
        $security_patch = false;
        $interface_change = false;
        $others = false;


        // =====================================================
        // LOOP SEMUA REQUEST LINE
        // =====================================================

        if (!empty($request_lines)):

            foreach ($request_lines as $line):

                $type  = strtoupper(trim($line->request_type_code ?? ''));
                $title = strtolower(trim($line->title ?? ''));
                $item  = strtolower(trim($line->request_item_name ?? ''));


                // =================================================
                // SOFTWARE
                // =================================================

                if ($type === 'SOFTWARE') {

                    $software = true;

                    if (
                        strpos($title, 'dev') !== false ||
                        strpos($title, 'development') !== false ||
                        strpos($item, 'development') !== false
                    ) {
                        $software_dev = true;
                    }

                    if (
                        strpos($title, 'change request') !== false ||
                        strpos($item, 'change request') !== false
                    ) {
                        $software_change = true;
                    }

                    if (
                        strpos($title, 'install') !== false ||
                        strpos($item, 'install') !== false
                    ) {
                        $software_install = true;
                    }

                    if (
                        strpos($title, 'update') !== false ||
                        strpos($title, 'upgrade') !== false ||
                        strpos($title, 'license') !== false ||
                        strpos($item, 'update') !== false
                    ) {
                        $software_update = true;
                    }

                    if (
                        strpos($title, 'trouble') !== false ||
                        strpos($item, 'trouble') !== false
                    ) {
                        $software_trouble = true;
                    }
                }


                // =================================================
                // HARDWARE
                // =================================================

                if ($type === 'HARDWARE') {

                    $hardware = true;

                    if (
                        strpos($title, 'pengadaan') !== false ||
                        strpos($title, 'purchase') !== false ||
                        strpos($title, 'laptop') !== false ||
                        strpos($item, 'purchase') !== false
                    ) {
                        $hardware_purchase = true;
                    }

                    if (
                        strpos($title, 'perbaikan') !== false ||
                        strpos($title, 'repair') !== false ||
                        strpos($item, 'repair') !== false
                    ) {
                        $hardware_repair = true;
                    }

                    if (
                        strpos($title, 'disposal') !== false ||
                        strpos($item, 'disposal') !== false
                    ) {
                        $hardware_disposal = true;
                    }
                }


                // =================================================
                // DATA
                // =================================================

                if ($type === 'DATA') {

                    $data_type = true;

                    if (
                        strpos($title, 'new register') !== false ||
                        strpos($item, 'new register') !== false
                    ) {
                        $data_register = true;
                    }

                    if (strpos($title, 'update') !== false) {
                        $data_update = true;
                    }

                    if (
                        strpos($title, 'delete') !== false ||
                        strpos($item, 'delete') !== false
                    ) {
                        $data_delete = true;
                    }
                }


                // =================================================
                // USER SETTING
                // =================================================

                if (
                    $type === 'USER_SETTING' ||
                    $type === 'USER SETTING'
                ) {

                    $user_setting = true;

                    if (
                        strpos($title, 'new register') !== false ||
                        strpos($item, 'new register') !== false
                    ) {
                        $user_register = true;
                    }

                    if (
                        strpos($title, 'update') !== false ||
                        strpos($item, 'update') !== false
                    ) {
                        $user_update = true;
                    }

                    if (
                        strpos($title, 'delete') !== false ||
                        strpos($item, 'delete') !== false
                    ) {
                        $user_delete = true;
                    }
                }


                // =================================================
                // OTHER / NETWORK
                // =================================================

                if (
                    $type === 'NETWORK' ||
                    $type === 'OTHER'
                ) {

                    $other = true;
                }

                if (
                    strpos($title, 'vpn') !== false ||
                    strpos($title, 'wifi') !== false ||
                    strpos($title, 'network') !== false ||
                    strpos($item, 'network') !== false
                ) {
                    $network_setting = true;
                }

                if (
                    strpos($title, 'integration') !== false ||
                    strpos($item, 'integration') !== false
                ) {
                    $integration = true;
                }

                if (
                    strpos($title, 'security patch') !== false ||
                    strpos($item, 'security patch') !== false
                ) {
                    $security_patch = true;
                }

                if (
                    strpos($title, 'interface') !== false ||
                    strpos($item, 'interface') !== false
                ) {
                    $interface_change = true;
                }

                if (
                    strpos($title, 'other') !== false ||
                    strpos($item, 'other') !== false
                ) {
                    $others = true;
                }

            endforeach;

        endif;

        ?>


        <!-- =====================================================
             SINGLE MATRIX
        ====================================================== -->

        <table style="width: 100%; border-collapse: collapse;">

            <tr>

                <!-- SOFTWARE -->
                <td
                    class="matrix-col"
                    style="border-right: 1px solid #000; padding: 4px;"
                >

                    <div class="matrix-title">
                        <span class="box-check">
                            <?= $software ? 'X' : '&nbsp;'; ?>
                        </span>
                        Software
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $software_dev ? 'X' : '&nbsp;'; ?>
                        </span>
                        Program Development
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $software_change ? 'X' : '&nbsp;'; ?>
                        </span>
                        Change Request
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $software_install ? 'X' : '&nbsp;'; ?>
                        </span>
                        Installation
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $software_update ? 'X' : '&nbsp;'; ?>
                        </span>
                        Version Update / Upgrade
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $software_trouble ? 'X' : '&nbsp;'; ?>
                        </span>
                        Trouble
                    </div>

                </td>


                <!-- HARDWARE -->
                <td
                    class="matrix-col"
                    style="border-right: 1px solid #000; padding: 4px;"
                >

                    <div class="matrix-title">
                        <span class="box-check">
                            <?= $hardware ? 'X' : '&nbsp;'; ?>
                        </span>
                        Hardware
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $hardware_purchase ? 'X' : '&nbsp;'; ?>
                        </span>
                        Purchase
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $hardware_repair ? 'X' : '&nbsp;'; ?>
                        </span>
                        Repair
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $hardware_disposal ? 'X' : '&nbsp;'; ?>
                        </span>
                        Disposal
                    </div>

                </td>


                <!-- DATA -->
                <td
                    class="matrix-col"
                    style="border-right: 1px solid #000; padding: 4px;"
                >

                    <div class="matrix-title">
                        <span class="box-check">
                            <?= $data_type ? 'X' : '&nbsp;'; ?>
                        </span>
                        Data
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $data_register ? 'X' : '&nbsp;'; ?>
                        </span>
                        New Register
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $data_update ? 'X' : '&nbsp;'; ?>
                        </span>
                        Update
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $data_delete ? 'X' : '&nbsp;'; ?>
                        </span>
                        Delete
                    </div>

                </td>


                <!-- USER SETTING -->
                <td
                    class="matrix-col"
                    style="border-right: 1px solid #000; padding: 4px;"
                >

                    <div class="matrix-title">
                        <span class="box-check">
                            <?= $user_setting ? 'X' : '&nbsp;'; ?>
                        </span>
                        User Setting
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $user_register ? 'X' : '&nbsp;'; ?>
                        </span>
                        New Register
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $user_update ? 'X' : '&nbsp;'; ?>
                        </span>
                        Update
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $user_delete ? 'X' : '&nbsp;'; ?>
                        </span>
                        Delete
                    </div>

                </td>


                <!-- OTHER -->
                <td
                    class="matrix-col"
                    style="padding: 4px;"
                >

                    <div class="matrix-title">
                        <span class="box-check">
                            <?= $other ? 'X' : '&nbsp;'; ?>
                        </span>
                        Other
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $network_setting ? 'X' : '&nbsp;'; ?>
                        </span>
                        Network Setting
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $integration ? 'X' : '&nbsp;'; ?>
                        </span>
                        Integration
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $security_patch ? 'X' : '&nbsp;'; ?>
                        </span>
                        Security Patch
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $interface_change ? 'X' : '&nbsp;'; ?>
                        </span>
                        Interface Change
                    </div>

                    <div class="checkbox-item">
                        <span class="box-check">
                            <?= $others ? 'X' : '&nbsp;'; ?>
                        </span>
                        Others
                    </div>

                </td>

            </tr>

        </table>

    </td>

</tr>

      <!-- Pre-Meeting -->
      <tr>
        <td class="label-cell">
          Pre-Meeting
          <span class="sublabel">(If any Meeting)</span>
        </td>
        <td colspan="5"><?= html_escape($request->pre_meeting); ?></td>
      </tr>

      <!-- Detail Request -->
      <tr>
        <td class="label-cell">
          Detail Request *
          <span class="sublabel">(Background, Purpose, Area of impact, etc)</span>
        </td>
        <td colspan="5" style="min-height: 50px; white-space: pre-wrap;"><?= html_escape($request->description); ?></td>
      </tr>

      <!-- Attachment -->
      <tr>
        <td class="label-cell">
          Attachment
          <span class="sublabel">(Lampiran)</span>
        </td>
        <td colspan="5">
          <?php if (empty($attachments)): ?>
            -
          <?php else: ?>
            <?php 
              $att_names = array();
              foreach ($attachments as $att) {
                $att_names[] = html_escape($att->file_name);
              }
              echo implode(', ', $att_names);
            ?>
          <?php endif; ?>
        </td>
      </tr>
    </table>
		
    <!-- Section 2: TESTING PLAN/RESULT CONFIRMATION -->
    <div class="section-header">TESTING PLAN/RESULT CONFIRMATION (RENCANA PENGUJIAN/KONFIRMASI HASIL)</div>
    <table class="grid-table">
      <thead>
        <tr style="background-color: #f8fafc; text-align: center;">
          <th width="20%">Execute by <span class="sublabel">(Oleh)</span></th>
          <th width="20%">Date of Testing <span class="sublabel">(Tgl Pengujian)</span></th>
          <th width="20%">Test Completion Date <span class="sublabel">(Tgl Selesai)</span></th>
          <th width="20%">Result <span class="sublabel">(Hasil)</span></th>
          <th width="20%">Working Type</th>
        </tr>
      </thead>
      <tbody>
        <tr style="text-align: center;">
          <td><?= !empty($testing_logs) ? html_escape($testing_logs[0]->tester_name) : '-'; ?></td>
          <td><?= !empty($testing_logs) ? date('d M Y', strtotime($testing_logs[0]->test_date)) : '-'; ?></td>
          <td><?= !empty($testing_logs) ? date('d M Y', strtotime($testing_logs[0]->created_at)) : '-'; ?></td>
          <td>
            <?php if (!empty($testing_logs)): ?>
              <strong><?= strtoupper($testing_logs[0]->test_status); ?></strong>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td style="text-align: left; padding-left: 8px;">
            <?php $working_type = strtolower(trim((string) ($request->working_type ?? ''))); ?>
            <div class="checkbox-item">
              <span class="box-check"><?= $working_type === 'internal' ? 'X' : '&nbsp;'; ?></span> Internal
            </div>
            <div class="checkbox-item">
              <span class="box-check"><?= $working_type === 'vendor' ? 'X' : '&nbsp;'; ?></span> Vendor
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Section 3: WORKING RESULT -->
    <div class="section-header">WORKING RESULT (HASIL PENGERJAAN)</div>
    <table class="grid-table">
      <thead>
        <tr style="background-color: #f8fafc; text-align: center;">
          <th width="18%">Execute by <span class="sublabel">(Oleh)</span></th>
          <th width="18%">Request Date <span class="sublabel">(Tgl Request)</span></th>
          <th width="18%">Date of Completion <span class="sublabel">(Tgl Selesai)</span></th>
          <th width="18%">Result <span class="sublabel">(Hasil)</span></th>
          <th width="28%">Resolution & Remarks</th>
        </tr>
      </thead>
      <tbody>
        <tr style="text-align: center;">
          <td><?= !empty($work_result) ? html_escape($work_result->worker_name) : '-'; ?></td>
          <td><?= date('d M Y', strtotime($request->created_at)); ?></td>
          <td><?= !empty($work_result) ? date('d M Y', strtotime($work_result->completion_date)) : '-'; ?></td>
          <td> <?php if (!empty($testing_logs)): ?>
              <strong><?= strtoupper($testing_logs[0]->test_status); ?></strong>
            <?php else: ?>
              -
            <?php endif; ?></td>
          <td style="text-align: left; font-size: 10px;">
            <?= !empty($work_result) ? html_escape($work_result->resolution_details) : '-'; ?>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Section 4: APPROVAL SIGNATURES TABLE -->
    <table class="grid-table" style="margin-top: 5px;">
      <thead>
        <tr style="background-color: #f8fafc; text-align: center; font-size: 10px;">
          <th width="16%">Requestor <span class="sublabel">(Pemohon)</span></th>
          <th width="16%">HR/GA <span class="sublabel">(Department Manager)</span></th>
          <th width="32%" colspan="2">IT
            <table style="width:100%; margin-top:2px; border-top:1px solid #000;">
              <tr>
                <td width="50%" style="border:none; border-right:1px solid #000; padding:0;">PIC</td>
                <td width="50%" style="border:none; padding:0;">Verified</td>
              </tr>
            </table>
          </th>
          <th width="18%">Approved <span class="sublabel">By VP Director (CIO)</span></th>
          <th width="18%">Completed <span class="sublabel">(Departement IT)</span></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <!-- Requestor -->
          <td class="signature-box">
						<?php if (!empty($request->requestor_signature)): ?>

								<img
										src="<?= base_url('uploads/signatures/' . $request->requestor_signature); ?>"
										alt="Signature"
										style="
												max-width: 250px;
												max-height: 120px;
												width: auto;
												height: auto;
												object-fit: contain;
										">

						<?php endif; ?>
            <strong style="font-size: 10px;"><?= html_escape($request->requestor_name); ?></strong>
          </td>
          <!-- Dept Manager -->
          <td class="signature-box">
						<?php if (!empty($request->manager_signature)): ?>

								<img
										src="<?= base_url('uploads/signatures/' . $request->manager_signature); ?>"
										alt="Manager Signature"
										style="
												display: block;
												max-width: 250px;
												max-height: 120px;
												width: auto;
												height: auto;
												object-fit: contain;
										">

						<?php endif; ?>
            <strong style="font-size: 10px;"><?= html_escape($request->manager_name); ?></strong>
          </td>
          <!-- IT PIC -->
          <td class="signature-box" width="16%">
						<?php if (!empty($request->assigned_signature)): ?>

								<img
										src="<?= base_url('uploads/signatures/' . $request->assigned_signature); ?>"
										alt="Assigned Signature"
										style="
												display: block;
												max-width: 250px;
												max-height: 120px;
												width: auto;
												height: auto;
												object-fit: contain;
										">

						<?php endif; ?>
            <?= html_escape($request->assigned_name ? $request->assigned_name : ($request->vendor_name ? $request->vendor_name : '')); ?>
          </td>
          <!-- IT Verified -->
          <td class="signature-box" width="16%">
            <?php 
              $it_ver = '';
              foreach ($approvals as $a) {
                if ($a->role_level === 'Admin IT' || $a->role_level === 'IT Lead') {
                  $it_ver = $a->approver_name;
                }
              }
              echo html_escape($it_ver);
            ?>
          </td>
          <!-- Director -->
          <td class="signature-box">
						<?php if (!empty($request->vp_signature)): ?>

								<img
										src="<?= base_url('uploads/signatures/' . $request->vp_signature); ?>"
										alt="Manager Signature"
										style="
												display: block;
												max-width: 250px;
												max-height: 120px;
												width: auto;
												height: auto;
												object-fit: contain;
										">

						<?php endif; ?>
            <strong style="font-size: 10px;"><?= html_escape($request->vp_name); ?></strong>
          </td>
          <!-- Completed Stamp -->
          <td class="signature-box">
            <?php if ($request->status_code === 'COMPLETED'): ?>
              <strong style="color: green;">✓ COMPLETED</strong>
            <?php endif; ?>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Section 5: Note/Remarks From IT -->
    <table class="grid-table" style="margin-top: 5px;">
      <tr>
        <td width="20%" class="label-cell">
          Note/Remarks From IT
          <span class="sublabel">(Catatan dari IT)</span>
        </td>
        <td width="80%" style="min-height: 25px;">
          <?= !empty($work_result) && $work_result->vendor_notes ? html_escape($work_result->vendor_notes) : ''; ?>
        </td>
      </tr>
    </table>

  </div>

  <div style="max-width: 800px; margin: 4px auto 0 auto;" class="footer-note">
    *: Harus diisi/Must be Filled
  </div>

</body>
</html>
