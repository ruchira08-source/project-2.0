                <!-- ===== PANEL 4: MANAGE ASSIGNMENTS + SUBMISSION TRACKING ===== -->
                <div id="assign-sub-manage" class="assign-subpanel" style="display:none;">
                    <?php
                    $my_published_sas = [];
                    if (isset($db['subject_assignments'])) {
                        foreach ($db['subject_assignments'] as $sa) {
                            if (in_array($sa['subject_name'], $faculty_subjects)) $my_published_sas[] = $sa;
                        }
                    }
                    $my_published_sas = array_reverse($my_published_sas);
                    ?>
                    <div style="text-align:center; margin-bottom:2rem;">
                        <h2 style="font-size:2rem; color:#4f46e5; font-weight:800; margin-bottom:0.5rem;"><i class="fa-solid fa-chart-bar" style="margin-right:0.5rem;"></i>Manage Assignments</h2>
                        <p style="color:var(--text-muted);">Select filters and assignment to view student submissions and grade them.</p>
                    </div>

                    <?php if (empty($my_published_sas)): ?>
                    <div style="padding:3rem; text-align:center; background:white; border-radius:12px; border:1px solid var(--border-color); color:var(--text-muted); box-shadow:var(--box-shadow-subtle);">
                        <i class="fa-solid fa-inbox" style="font-size:3rem; color:#cbd5e1; display:block; margin-bottom:1rem;"></i>
                        <h4 style="color:#94a3b8; margin-bottom:0.5rem;">No assignments published yet</h4>
                        <p style="font-size:0.9rem;">Go to the <strong>Upload Assignment</strong> tab to publish your first assignment.</p>
                    </div>
                    <?php else: ?>
                    
                    <!-- Filter UI -->
                    <div style="background:white; border:1px solid var(--border-color); border-radius:12px; padding:1.5rem; margin-bottom:1.5rem; box-shadow:var(--box-shadow-subtle);">
                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:1rem; align-items:end;">
                            <div>
                                <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:0.35rem;">Department</label>
                                <select id="filter_dept" class="manage-filter" style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:6px; font-family:inherit; font-size:0.9rem; background:white;">
                                    <option value="">All</option>
                                    <option value="Computer Engineering">Computer Engineering</option>
                                    <option value="Information Technology">Information Technology</option>
                                    <option value="Electronics Engineering">Electronics</option>
                                    <option value="Mechanical Engineering">Mechanical</option>
                                    <option value="Civil Engineering">Civil</option>
                                </select>
                            </div>
                            <div>
                                <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:0.35rem;">Year</label>
                                <select id="filter_year" class="manage-filter" style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:6px; font-family:inherit; font-size:0.9rem; background:white;">
                                    <option value="">All</option>
                                    <option value="First Year">First Year</option>
                                    <option value="Second Year">Second Year</option>
                                    <option value="Third Year">Third Year</option>
                                    <option value="Final Year">Final Year</option>
                                </select>
                            </div>
                            <div>
                                <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:0.35rem;">Semester</label>
                                <select id="filter_sem" class="manage-filter" style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:6px; font-family:inherit; font-size:0.9rem; background:white;">
                                    <option value="">All</option>
                                    <?php for($i=1; $i<=8; $i++) echo "<option value='Sem $i'>Semester $i</option>"; ?>
                                </select>
                            </div>
                            <div>
                                <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:0.35rem;">Division</label>
                                <select id="filter_div" class="manage-filter" style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:6px; font-family:inherit; font-size:0.9rem; background:white;">
                                    <option value="">All</option>
                                    <option value="A">Div A</option>
                                    <option value="B">Div B</option>
                                    <option value="C">Div C</option>
                                    <option value="D">Div D</option>
                                </select>
                            </div>
                            <div style="grid-column: span 2;">
                                <label style="display:block; font-size:0.85rem; font-weight:600; color:#475569; margin-bottom:0.35rem;">Select Assignment</label>
                                <select id="filter_assignment" style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:6px; font-family:inherit; font-size:0.9rem; background:white;">
                                    <option value="">-- Select an Assignment --</option>
                                    <?php foreach($my_published_sas as $sa): ?>
                                    <option value="<?= $sa['id'] ?>" data-dept="<?= htmlspecialchars($sa['department'] ?? '') ?>" data-sem="<?= htmlspecialchars($sa['semester'] ?? '') ?>" data-div="<?= htmlspecialchars($sa['division'] ?? '') ?>">
                                        <?= htmlspecialchars($sa['subject_name'] . ' - ' . $sa['assignment_title']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <button onclick="loadAssignmentStudents()" style="width:100%; background:#4f46e5; color:white; border:none; padding:0.65rem; border-radius:6px; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:0.4rem; font-size:0.9rem;">
                                    <i class="fa-solid fa-search"></i> View Students
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Data Elements for JS to consume -->
                    <div id="manage_data_store" style="display:none;">
                        <?php 
                        // Output students array
                        echo "<script>var _allStudents = " . json_encode($db['students']) . ";</script>";
                        
                        // Output submissions grouped by subject_assignment_id
                        $all_subs = [];
                        if (isset($db['assignment_submissions'])) {
                            foreach ($db['assignment_submissions'] as $sub) {
                                $said = $sub['subject_assignment_id'];
                                if (!isset($all_subs[$said])) $all_subs[$said] = [];
                                $all_subs[$said][$sub['student_id']] = $sub;
                            }
                        }
                        echo "<script>var _allSubmissions = " . json_encode($all_subs) . ";</script>";
                        ?>
                    </div>

                    <!-- Grading Table Container -->
                    <div id="grading_container" style="display:none; background:white; border:1px solid var(--border-color); border-radius:12px; overflow:hidden; box-shadow:var(--box-shadow-subtle);">
                        <div style="padding:1rem 1.5rem; background:#f8fafc; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center;">
                            <h3 style="margin:0; font-size:1.05rem; color:#1e293b;"><i class="fa-solid fa-users" style="color:#4f46e5; margin-right:0.5rem;"></i>Student Submissions</h3>
                            <div id="grading_stats" style="font-size:0.85rem; font-weight:600; color:#64748b; background:white; padding:0.25rem 0.75rem; border:1px solid var(--border-color); border-radius:20px;">
                                Total: 0 | Submitted: 0 | Pending: 0
                            </div>
                        </div>
                        <div style="overflow-x:auto;">
                            <table style="width:100%; border-collapse:collapse; min-width:700px;">
                                <thead style="background:#f1f5f9; font-size:0.75rem; text-transform:uppercase; color:#475569; letter-spacing:0.05em;">
                                    <tr>
                                        <th style="padding:0.9rem 1.25rem; text-align:left; border-bottom:1px solid var(--border-color);">PRN</th>
                                        <th style="padding:0.9rem 1.25rem; text-align:left; border-bottom:1px solid var(--border-color);">Student Name</th>
                                        <th style="padding:0.9rem 1.25rem; text-align:center; border-bottom:1px solid var(--border-color);">Submission Status</th>
                                        <th style="padding:0.9rem 1.25rem; text-align:left; border-bottom:1px solid var(--border-color);">File</th>
                                        <th style="padding:0.9rem 1.25rem; text-align:left; border-bottom:1px solid var(--border-color);">Marks</th>
                                        <th style="padding:0.9rem 1.25rem; text-align:center; border-bottom:1px solid var(--border-color);">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="grading_tbody">
                                    <!-- Populated via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
