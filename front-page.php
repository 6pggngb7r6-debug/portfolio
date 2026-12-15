<?php
/** Single-page home: hero, booking options, about, care areas, testimonials, FAQ and appointment form. */
get_header();
?>

<main id="top">

  <!-- Hero -->
  <section class="hero">
    <div>
    <h1>Care for the brain and nervous system</h1>
    <p class="lead">Clear diagnosis and personal treatment plans for headaches, epilepsy, stroke recovery, movement disorders and memory concerns.</p>
    <div class="btns">
      <a class="btn" href="#book">Book an appointment</a>
      <a class="btn ghost" href="#who">Meet the doctor</a>
    </div>
    <div class="stats">
      <div><strong>Reg. No. 00000</strong>Registered specialist</div>
      <div><strong>15+ years</strong>In practice</div>
      <div><strong>Confidential</strong>Private consultations</div>
    </div>
    <p class="hint">Move your cursor or tap the background to fire a neuron.</p>
    </div>
    <div class="portrait">
      <?php $photo = neurocare_opt( 'doctor_photo' ); if ( $photo ) : ?>
      <img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( neurocare_opt( 'doctor_name' ) ); ?>">
      <?php else : ?>
      <svg viewBox="0 0 400 440" role="img" aria-label="Illustration of a smiling doctor with a stethoscope">
        <defs>
          <linearGradient id="bgg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ec2f9b"/><stop offset="1" stop-color="#c026d3"/></linearGradient>
          <clipPath id="clip"><circle cx="200" cy="220" r="180"/></clipPath>
        </defs>
        <circle class="ring" cx="200" cy="220" r="196" fill="none" stroke="#b0126f" stroke-width="2" stroke-dasharray="6 14" stroke-linecap="round"/>
        <circle cx="200" cy="220" r="180" fill="url(#bgg)"/>
        <g clip-path="url(#clip)">
          <path d="M30 440 C30 350 110 322 200 322 C290 322 370 350 370 440 Z" fill="#ffffff"/>
          <path d="M162 324 L200 392 L238 324 Z" fill="#b0126f"/>
          <path d="M150 326 L196 416 L160 440 L108 440 Z M250 326 L204 416 L240 440 L292 440 Z" fill="#fbd6ea"/>
          <path d="M165 330 C160 400 190 425 214 410 C236 396 238 360 236 330" fill="none" stroke="#1b0c3a" stroke-width="5" stroke-linecap="round"/>
          <circle cx="214" cy="412" r="11" fill="#f472b6"/>
          <rect x="262" y="372" width="48" height="16" rx="4" fill="#ec2f9b"/>
          <rect x="179" y="282" width="42" height="52" rx="14" fill="#c48a67"/>
          <ellipse cx="136" cy="222" rx="9" ry="16" fill="#cf9572"/>
          <ellipse cx="264" cy="222" rx="9" ry="16" fill="#cf9572"/>
          <ellipse cx="200" cy="218" rx="64" ry="78" fill="#d9a07c"/>
          <path d="M136 212 C128 134 168 114 200 114 C236 114 274 134 264 212 C254 172 232 160 200 160 C168 160 146 172 136 212 Z" fill="#1b0c3a"/>
          <path d="M162 197 Q177 190 192 197 M208 197 Q223 190 238 197" fill="none" stroke="#1b0c3a" stroke-width="4" stroke-linecap="round"/>
          <circle cx="177" cy="222" r="5" fill="#1b0c3a"/><circle cx="223" cy="222" r="5" fill="#1b0c3a"/>
          <rect x="156" y="205" width="42" height="34" rx="12" fill="none" stroke="#b0126f" stroke-width="3.5"/>
          <rect x="202" y="205" width="42" height="34" rx="12" fill="none" stroke="#b0126f" stroke-width="3.5"/>
          <path d="M198 220 L202 220" stroke="#b0126f" stroke-width="3.5"/>
          <path d="M200 232 L195 254 Q200 258 207 254" fill="none" stroke="#b9805e" stroke-width="3" stroke-linecap="round"/>
          <path d="M178 272 Q200 292 222 272" fill="none" stroke="#7a3b2e" stroke-width="4.5" stroke-linecap="round"/>
        </g>
      </svg>
      <?php endif; ?>
      <div class="badge"><strong><?php echo esc_html( neurocare_opt( 'doctor_name' ) ); ?></strong>MD, DM Neurology</div>
    </div>
  </section>

  <!-- Call-to-action options -->
  <section id="book">
    <h2>How would you like to see us?</h2>
    <p class="sub">Choose the option that suits you. We reply within one working day.</p>
    <div class="cta">
      <a href="mailto:<?php echo esc_html( neurocare_opt( 'email' ) ); ?>?subject=Clinic%20appointment" style="--c:#c026d3">
        <strong>Visit the clinic</strong><span>Book an in-person consultation and examination.</span>
      </a>
      <a href="mailto:<?php echo esc_html( neurocare_opt( 'email' ) ); ?>?subject=Online%20consultation" style="--c:#b0126f">
        <strong>Online consultation</strong><span>Speak to the doctor by video from home.</span>
      </a>
      <a href="tel:<?php echo esc_attr( neurocare_phone_raw() ); ?>" style="--c:#f472b6">
        <strong>Call us now</strong><span>Talk to our team to find the right time.</span>
      </a>
    </div>
  </section>

  <!-- Who we are -->
  <section id="who">
    <div class="panel who">
      <div>
        <h2>Who we are</h2>
        <p>We are a neurology clinic focused on listening first. Every patient gets time for a full history and a careful examination before any test or medicine is suggested.</p>
        <p><?php echo esc_html( neurocare_opt( 'doctor_name' ) ); ?> leads the clinic and has treated thousands of patients with migraine, epilepsy, stroke and movement disorders. He believes the best care starts with a patient who feels heard.</p>
      </div>
      <ul class="facts">
        <li><strong>MD, DM Neurology</strong>Government Medical College, 2008</li>
        <li><strong>15 years of experience</strong>Update with your own figure</li>
        <li><strong>Advanced training</strong>Epilepsy and stroke fellowship (sample)</li>
        <li><strong>Languages</strong>English, Telugu, Hindi</li>
      </ul>
    </div>
  </section>


  <!-- Flagship focus -->
  <section id="care">
    <div class="sec-head"><h2>Flagship areas of care</h2>
      <p class="sub">Three areas where we see the most patients, with a plan built around your daily life.</p></div>
    <div class="three">
      <div class="card" style="--c:#c026d3"><h3>Epilepsy and seizures</h3>
        <p>Careful diagnosis and steady control of seizures.</p>
        <ul class="ticks"><li>Routine and sleep EEG</li><li>Right medicine at the lowest effective dose</li><li>Advice on driving, work and pregnancy</li><li>Referral for surgery when seizures persist</li></ul></div>
      <div class="card" style="--c:#ec2f9b"><h3>Migraine and headache</h3>
        <p>Find the pattern, then reduce how often it strikes.</p>
        <ul class="ticks"><li>Review of triggers and headache diary</li><li>Preventive and rescue treatment plans</li><li>Nerve blocks and botulinum toxin when suitable</li><li>Checks for warning signs before treatment</li></ul></div>
      <div class="card" style="--c:#b0126f"><h3>Stroke prevention and recovery</h3>
        <p>Act early, lower the risk of a second stroke.</p>
        <ul class="ticks"><li>Prompt assessment after a mini-stroke (TIA)</li><li>Heart rhythm and artery checks</li><li>Targets for blood pressure, sugar and cholesterol</li><li>Rehabilitation planning with therapists</li></ul></div>
    </div>
  </section>

  <!-- Scope of care -->
  <section>
    <div class="panel">
      <div class="sec-head"><h2>Scope of neurological care</h2>
        <p class="sub">Four groups of conditions we assess and treat in clinic.</p></div>
      <div class="split">
        <div><h3 style="margin:0 0 8px">Brain and seizures</h3>
          <ul class="ticks" style="--c:#c026d3"><li>Epilepsy, fainting and blackouts</li><li>Migraine, cluster and tension headache</li><li>Brain infections and inflammation</li></ul></div>
        <div><h3 style="margin:0 0 8px">Stroke and blood vessels</h3>
          <ul class="ticks" style="--c:#b0126f"><li>Stroke and TIA follow-up</li><li>Dizziness and vertigo</li><li>Risk assessment and prevention</li></ul></div>
        <div><h3 style="margin:18px 0 8px">Movement and memory</h3>
          <ul class="ticks" style="--c:#f472b6"><li>Parkinson's disease and tremor</li><li>Memory loss and dementia</li><li>Balance and walking problems</li></ul></div>
        <div><h3 style="margin:18px 0 8px">Nerves and muscles</h3>
          <ul class="ticks" style="--c:#ec2f9b"><li>Neuropathy, numbness and tingling</li><li>Back and neck nerve pain</li><li>Muscle weakness and myasthenia</li></ul></div>
      </div>
    </div>
  </section>

  <!-- Conditions -->
  <section>
    <div class="panel">
      <div class="sec-head"><h2>Conditions we commonly evaluate</h2>
        <p class="sub">A clear diagnosis comes first. Treatment follows only after we understand the cause.</p></div>
      <div class="grid">
        <div style="--c:#c026d3"><h3>Seizures and epilepsy</h3><p>Description of the episode, EEG and imaging when needed.</p></div>
        <div style="--c:#ec2f9b"><h3>Chronic migraine</h3><p>Headaches on many days a month, with a prevention plan.</p></div>
        <div style="--c:#b0126f"><h3>Stroke and TIA</h3><p>Sudden weakness or speech change, and what to do after.</p></div>
        <div style="--c:#f472b6"><h3>Parkinson's disease</h3><p>Slowness, stiffness and tremor, managed over the long term.</p></div>
        <div style="--c:#c026d3"><h3>Memory problems</h3><p>Forgetfulness that affects daily life, assessed step by step.</p></div>
        <div style="--c:#ec2f9b"><h3>Peripheral neuropathy</h3><p>Burning, numb or tingling feet and hands, often linked to diabetes.</p></div>
        <div style="--c:#b0126f"><h3>Vertigo and dizziness</h3><p>Separating inner ear causes from brain causes.</p></div>
        <div style="--c:#f472b6"><h3>Sciatica and nerve pain</h3><p>Pain that travels down the arm or leg.</p></div>
        <div style="--c:#c026d3"><h3>Bell's palsy</h3><p>Sudden facial weakness and early treatment.</p></div>
      </div>
    </div>
  </section>

  <!-- Why choose us -->
  <section id="why">
    <div class="panel why">
      <div>
        <h2>Why choose us</h2>
        <p class="sub" style="margin:0">Neurological conditions can feel frightening. We aim to make your care clear and calm.</p>
      </div>
      <ul>
        <li style="--c:#ec2f9b"><h3>Time to listen</h3><p>Long consultations, so nothing important is missed.</p></li>
        <li style="--c:#c026d3"><h3>Clear explanations</h3><p>We explain your diagnosis and options in plain language.</p></li>
        <li style="--c:#b0126f"><h3>Tests only when needed</h3><p>We order scans and lab work only when they change your treatment.</p></li>
        <li style="--c:#f472b6"><h3>Support for families</h3><p>Caregivers are welcome and guided through every step.</p></li>
      </ul>
    </div>
  </section>


  <!-- Consultation process and when to consult -->
  <section>
    <div class="panel split">
      <div>
        <h2>Your consultation, step by step</h2>
        <ol class="steps">
          <li><h3>Book your visit</h3><p>Use the form below, call, or message us on WhatsApp.</p></li>
          <li><h3>Tell your story</h3><p>A private conversation about symptoms, medicines and family history.</p></li>
          <li><h3>Neurological examination</h3><p>Strength, reflexes, balance, vision and memory checks.</p></li>
          <li><h3>Tests only if needed</h3><p>EEG, MRI, nerve studies or blood tests when they will change your care.</p></li>
          <li><h3>Your plan</h3><p>Findings explained clearly, with treatment options and follow-up dates.</p></li>
        </ol>
      </div>
      <div>
        <h2>When to see a neurologist</h2>
        <ul class="ticks" style="gap:14px;font-size:15.5px">
          <li><strong style="color:var(--text)">Headaches that are new, worsening or frequent.</strong> Especially if they wake you at night.</li>
          <li><strong style="color:var(--text)">Blackouts, jerks or staring spells.</strong> Any unexplained loss of awareness.</li>
          <li><strong style="color:var(--text)">Tremor, stiffness or slow movement.</strong> Or frequent falls and balance trouble.</li>
          <li><strong style="color:var(--text)">Memory or thinking changes.</strong> Getting lost, repeating questions, missing bills.</li>
          <li><strong style="color:var(--text)">Numbness, tingling or weakness.</strong> That lasts more than a few days.</li>
        </ul>
        <p class="alert"><strong>Emergency:</strong> sudden face drooping, arm weakness, slurred speech or the worst headache of your life needs a hospital emergency room right away. Do not wait for an appointment.</p>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section id="testimonials">
    <h2>What patients say</h2>
    <p class="sub">Words from people we have cared for.</p>
    <div class="quotes">
      <blockquote style="--c:#ec2f9b">
        <p>My migraines went from weekly to rare. The doctor took time to understand my triggers.</p>
        <cite>Patient A, migraine</cite>
      </blockquote>
      <blockquote style="--c:#c026d3">
        <p>We finally understood my father's diagnosis, and what to expect, in words we could follow.</p>
        <cite>Family member B, Parkinson's care</cite>
      </blockquote>
      <blockquote style="--c:#b0126f">
        <p>Calm, patient and thorough. I felt safe from the first visit through my recovery.</p>
        <cite>Patient C, stroke recovery</cite>
      </blockquote>
    </div>
    <p class="note">These are sample testimonials. Replace them with real ones, with patient permission, before publishing.</p>
  </section>

  <!-- FAQ -->
  <section id="faq">
    <div class="panel">
      <div class="sec-head"><h2>Frequently asked questions</h2></div>
      <details><summary>What does a neurologist treat?</summary><p>A neurologist diagnoses and treats conditions of the brain, spinal cord, nerves and muscles, such as epilepsy, migraine, stroke, Parkinson's disease, dementia and neuropathy.</p></details>
      <details><summary>Do I need a scan for every headache?</summary><p>No. Most headaches are diagnosed from your history and examination. Scans are advised when there are warning signs, such as sudden onset, weakness, or changes in vision or speech.</p></details>
      <details><summary>Is an EEG painful?</summary><p>No. Small sensors are placed on the scalp to record brain activity. It is painless and usually takes 20 to 40 minutes.</p></details>
      <details><summary>Can epilepsy be controlled?</summary><p>For many people, yes. The right medicine and good sleep and routine often keep seizures well controlled. We review your plan regularly.</p></details>
      <details><summary>Is my information kept private?</summary><p>Yes. Your records and conversations are kept confidential, following medical ethics and the law.</p></details>
    </div>
  </section>

  <!-- Locations and booking -->
  <section id="appointment">
    <div class="sec-head"><h2>Locations and appointments</h2>
      <p class="sub">Sample details. Replace with your own clinics and timings.</p></div>
    <div class="split">
      <div style="display:grid;gap:20px;align-content:start">
        <div class="panel loc"><h3>City Hospital, Vijayawada</h3>
          <p>Main Road, Governorpet, Vijayawada 520002</p><p>Mon, Tue, Wed, Fri: 09:30 to 16:00</p>
          <p><a href="tel:<?php echo esc_attr( neurocare_phone_raw() ); ?>"><?php echo esc_html( neurocare_opt( 'phone' ) ); ?></a></p></div>
        <div class="panel loc"><h3>Neuro Care Clinic</h3>
          <p>MG Road, Benz Circle, Vijayawada 520010</p><p>Evenings: 18:00 to 20:00 &middot; Sunday closed</p>
          <p><a href="mailto:<?php echo esc_html( neurocare_opt( 'email' ) ); ?>"><?php echo esc_html( neurocare_opt( 'email' ) ); ?></a> &middot; <a href="https://wa.me/<?php echo esc_attr( neurocare_wa() ); ?>">WhatsApp</a></p></div>
      </div>
      <div class="panel">
        <h3 style="margin:0 0 14px;font-size:20px">Request an appointment</h3>
        <form id="appt">
          <label>Full name<input name="n" required autocomplete="name"></label>
          <label>Phone number<input name="p" type="tel" required autocomplete="tel"></label>
          <label>Clinic<select name="c"><option>City Hospital</option><option>Neuro Care Clinic</option></select></label>
          <label>Preferred date<input name="d" type="date" required></label>
          <label class="full">Main concern<select name="k"><option>Headache or migraine</option><option>Epilepsy or seizures</option><option>Stroke or TIA</option><option>Parkinson's or tremor</option><option>Memory problems</option><option>Numbness or nerve pain</option><option>Second opinion</option><option>Something else</option></select></label>
          <label class="full">Brief notes (optional)<textarea name="m" rows="3"></textarea></label>
          <button class="btn full" type="submit">Send request on WhatsApp</button>
        </form>
        <p class="note">Your request opens a private WhatsApp message to the clinic desk. They will call to confirm the time.</p>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
