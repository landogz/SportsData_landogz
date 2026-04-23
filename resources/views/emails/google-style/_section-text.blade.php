@php
  $label = $sec['label'] ?? '';
  $sublabel = $sec['sublabel'] ?? '';
  $labelRight = $sec['label_right'] ?? '';
  $headline = $sec['headline'] ?? '';
  $body = $sec['body'] ?? '';
  $ctaText = $sec['cta_text'] ?? 'Learn more';
  $sectionIndex = (int) ($sectionIndex ?? -1);
  $isSection2Text = (($sec['layout'] ?? '') === 'image_left');
  $s2Format = (string) ($sec['format'] ?? 'NBA4core');
  /** Absolute URL required: many clients strip relative url(/img/...) in inline styles, leaving url(''). */
  $s2BannerImgUrl = match ($s2Format) {
      'NFL4core', 'CFB4core' => url('/img/helmets/nfl4coretop.png'),
      'CBB4core' => url('/img/helmets/matchup.png'),
      default => url('/img/helmets/matchup.png'),
  };
  $s2BannerLabel = match ($s2Format) {
      'NFL4core' => 'NFL 4 CORE',
      'CFB4core' => 'CFB 4 CORE',
      'CBB4core' => 'CBB 4 CORE',
      default => 'NBA 4 CORE',
  };
  $durKey = (string) ($sec['duration_pill'] ?? '2mins');
  $durLabel = match ($durKey) {
      '5mins' => '5 Minutes',
      'off' => '',
      default => '2 Minutes',
  };
  $showCorePill = (($sec['show_core_pill'] ?? '1') === '1' || ($sec['show_core_pill'] ?? '') === true);
@endphp
<table role="presentation" cellpadding="0" cellspacing="0" width="300" style="max-width:100%;">
  <tbody>
  <tr>
    <td align="center" valign="top">
      <table role="presentation" cellpadding="0" cellspacing="0" width="270" style="max-width:100%;">
        <tbody>
        @if($isSection2Text)
        <tr>
          <td align="left" valign="top" style="padding:0 0 10px;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="ec-gsec-s2-banner" style="border-radius:10px;overflow:hidden;border-collapse:separate;margin-top:20px;">
              <tbody>
              <tr>
                <td class="ec-gsec-s2-banner-inner" align="left" valign="top" bgcolor="#1f2937" style="padding:10px 10px;background-color:#1f2937;background-image:url({{ $s2BannerImgUrl }});background-size:cover;background-position:center;background-repeat:no-repeat;font-family:Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;color:#ffffff;">
                  <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                    <tbody>
                    <tr>
                      <td align="center" valign="top" style="padding:0 4px;">
                        <div style="font-family:'Oswald',Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;font-size:14px;line-height:16px;font-weight:700;letter-spacing:0.04em;text-shadow:0 1px 2px rgba(0,0,0,0.45);">
                          <span class="ec-gsec-s2-banner-label">{{ $s2BannerLabel }}</span>
                        </div>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
              </tbody>
            </table>
          </td>
        </tr>
        @endif
        @if($sectionIndex === 2)
        <tr>
          <td align="left" valign="top" style="padding:0 0 14px;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse:separate;background:#001E5F;border:3px solid #FF4500;border-radius:30px;margin:0;">
              <tbody>
              <tr>
                <td style="padding:3px;background:#ffffff;border-radius:26px;">
                  <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse:collapse;border:4px solid #001E5F;">
                    <tbody>
                    <tr>
                      <td width="41.666%" align="center" valign="middle" style="padding:20px;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:28px;line-height:32px;color:#2b2f36;font-weight:700;letter-spacing:0.02em;">SDXPERTS</td>
                      <td width="16.666%" align="center" valign="middle" style="padding:20px 0;background:#ffffff;">
                        <img src="{{ url('/img/MLBGroupOrange.png') }}" alt="Performance Image" width="60" height="60" style="display:inline-block;vertical-align:middle;width:60px;height:60px;border:0;outline:none;text-decoration:none;">
                      </td>
                      <td width="41.666%" align="center" valign="middle" style="padding:20px;background:#ffffff;font-family:'Oswald',Arial,sans-serif;font-size:28px;line-height:32px;color:#2b2f36;font-weight:700;letter-spacing:0.02em;">MARQUEE</td>
                    </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
              </tbody>
            </table>
          </td>
        </tr>
        @endif
        <tr>
          <td aria-hidden="true"><img src="{{ $gSpacer }}" width="1" height="36" alt="" style="display:block;border:0;"></td>
        </tr>
        <tr>
          <td class="ec-gsec-label" align="left" valign="top" style="font-family:Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;font-size:14px;line-height:21px;color:#5f6368;font-weight:700;">
            @if($labelRight !== '')
              <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td class="ec-gsec-label-main" align="left" style="padding:0;">{!! nl2br(e($label)) !!}</td>
                  <td class="ec-gsec-label-right" align="right" style="padding:0;white-space:nowrap;">{!! nl2br(e($labelRight)) !!}</td>
                </tr>
              </table>
            @else
              <span class="ec-gsec-label-main">{!! nl2br(e($label)) !!}</span>
            @endif
          </td>
        </tr>
        <tr class="ec-gsec-sublabel-spacer-row" style="{{ $sublabel === '' ? 'display:none' : '' }}">
          <td aria-hidden="true"><img src="{{ $gSpacer }}" width="1" height="8" alt="" style="display:block;border:0;"></td>
        </tr>
        <tr class="ec-gsec-sublabel-row" style="{{ $sublabel === '' ? 'display:none' : '' }}">
          <td class="ec-gsec-sublabel" align="left" valign="top" style="font-family:Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;font-size:14px;line-height:21px;color:#5f6368;font-weight:700;">
            {!! nl2br(e($sublabel)) !!}
          </td>
        </tr>
        <tr>
          <td aria-hidden="true"><img src="{{ $gSpacer }}" width="1" height="12" alt="" style="display:block;border:0;"></td>
        </tr>
        <tr>
          <td class="ec-gsec-headline" align="left" valign="top" style="font-family:Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;font-size:24px;line-height:36px;color:#202124;font-weight:500;">
            {!! nl2br(e($headline)) !!}
          </td>
        </tr>
        <tr>
          <td aria-hidden="true"><img src="{{ $gSpacer }}" width="1" height="12" alt="" style="display:block;border:0;"></td>
        </tr>
        <tr>
          <td class="ec-gsec-body" align="left" valign="top" style="font-family:Google Sans Text,Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;font-size:16px;line-height:24px;color:#5f6368;font-weight:400;">
            @foreach(preg_split("/\r\n|\n|\r/", (string) $body) as $line)
              @if($line !== '')<p style="margin:0 0 12px 0;">{!! nl2br(e($line)) !!}</p>@endif
            @endforeach
          </td>
        </tr>
        <tr>
          <td aria-hidden="true"><img src="{{ $gSpacer }}" width="1" height="16" alt="" style="display:block;border:0;"></td>
        </tr>
        <tr>
          <td align="left" valign="top">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
              <tbody>
              <tr>
                <td align="center" valign="top" bgcolor="{{ $ctaBg }}" style="font-family:Google Sans,Roboto,Helvetica Neue,Helvetica,Arial,sans-serif;font-size:16px;line-height:24px;color:#ffffff;font-weight:500;border-radius:100px;">
                  <a class="ec-gsec-cta" href="{{ $ctaUrl }}" style="text-decoration:none;background-color:{{ $ctaBg }};padding:13px 24px 11px;border-radius:100px;color:#ffffff;display:block;" target="_blank" rel="noopener noreferrer">{{ e($ctaText) }}</a>
                </td>
              </tr>
              </tbody>
            </table>
          </td>
        </tr>
        <tr>
          <td aria-hidden="true"><img src="{{ $gSpacer }}" width="1" height="36" alt="" style="display:block;border:0;"></td>
        </tr>
        </tbody>
      </table>
    </td>
  </tr>
  </tbody>
</table>
