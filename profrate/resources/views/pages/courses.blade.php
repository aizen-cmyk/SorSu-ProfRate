@extends('layouts.site')

@section('title', 'Courses | SorSU ProfRate')
@section('page', 'courses')
@section('hero_eyebrow', 'SorSU Bulan Campus')
@section('hero_title', 'Courses')

@section('content')
    <main class="content-shell placeholder-shell courses-shell">
      <section class="placeholder-card courses-card">
        <p class="eyebrow">SORSOGON STATE UNIVERSITY</p>
        <h2>Academic Offerings</h2>
        <p>Degree programs listed on the SorSU website.</p>

        <div class="course-groups">
          <section class="course-group" aria-labelledby="course-group-ict">
            <h2 id="course-group-ict">Information and Communications Technology</h2>
            <ul class="program-list">
              <li>
                <span class="program-name">Bachelor of Science in Computer Science</span>
                <span class="program-acronym">BSCS</span>
              </li>
              <li>
                <span class="program-name">Bachelor of Science in Information Technology</span>
                <span class="program-acronym">BSIT</span>
              </li>
              <li>
                <span class="program-name">Bachelor of Science in Information Systems</span>
                <span class="program-acronym">BSIS</span>
              </li>
            </ul>
          </section>

          <section class="course-group" aria-labelledby="course-group-business">
            <h2 id="course-group-business">Business and Accountancy</h2>
            <ul class="program-list">
              <li>
                <span class="program-name">Bachelor of Science in Accountancy</span>
                <span class="program-acronym">BSA</span>
              </li>
              <li>
                <span class="program-name">Bachelor of Science in Accounting Information System</span>
                <span class="program-acronym">BSAIS</span>
              </li>
              <li>
                <span class="program-name">Bachelor of Science in Entrepreneurship</span>
                <span class="program-acronym">BSEntrep</span>
              </li>
            </ul>
          </section>

          <section class="course-group" aria-labelledby="course-group-governance">
            <h2 id="course-group-governance">Governance and Public Service</h2>
            <ul class="program-list">
              <li>
                <span class="program-name">Bachelor of Public Administration</span>
                <span class="program-acronym">BPA</span>
              </li>
            </ul>
          </section>
        </div>

        <p class="course-sources">
          Sources:
          <a href="https://sorsu.edu.ph/curricular-offerings/" target="_blank" rel="noopener noreferrer">SorSU curricular offerings</a>,
          <a href="https://sorsu.edu.ph/curricular-offerings-2/" target="_blank" rel="noopener noreferrer">SorSU curricular offerings (second listing)</a>,
          <a href="https://sorsu.edu.ph/another-proud-milestone-for-sorsu-bulan/" target="_blank" rel="noopener noreferrer">Another proud milestone for SorSU Bulan</a>.
        </p>
      </section>
    </main>
@endsection
