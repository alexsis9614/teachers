<div class="sections">
	<?php global $parent_id;
	if (isset($loop_id)) $parent_id = $loop_id;
	$loop_index = 0;
	$loop_title = "Секции страницы";
	$loop_field = "sekcii_stranicy";
	while (have_rows('sekcii_stranicy')) {
		global $loop_id;
		$loop_index++;
		$loop_id++;
		the_row();
		if (get_row_layout() == 'demo_lesson' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'demo_lesson');
		}
		if (get_row_layout() == 'informaciya_na_glavnoj_s_kartinkami' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'informaciya_na_glavnoj_s_kartinkami');
		}
		if (get_row_layout() == 'informaciya_na_glavnoj' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'informaciya_na_glavnoj');
		}
		if (get_row_layout() == 'informaciya_s_ikonkami_na_glavnoj' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'informaciya_s_ikonkami_na_glavnoj');
		}
		if (get_row_layout() == 'blok__s_ikonkami_i_opisaniem' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'blok__s_ikonkami_i_opisaniem');
		}
		if (get_row_layout() == 'bloki_s_tekstom_na_glavnoj' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'bloki_s_tekstom_na_glavnoj');
		}
		if (get_row_layout() == 'shagi_i_etapy' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'shagi_i_etapy');
		}
		if (get_row_layout() == 'o_kompanii' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'o_kompanii');
		}
		if (get_row_layout() == 'blok_s_dokumentom' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'blok_s_dokumentom');
		}
		if (get_row_layout() == 'foto_i_opisanie_sprava' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'foto_i_opisanie_sprava');
		}
		if (get_row_layout() == 'akkreditaciya' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'accreditation-icons');
		}
		if (get_row_layout() == 'akkreditaciya_mini' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'accreditation-mini');
		}
		if (get_row_layout() == 'sistema_upravleniya' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'sistema_upravleniya');
		}
		if (get_row_layout() == 'programmy' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'programmy');
		}
		if (get_row_layout() == 'programmy-virtual' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'programmy-virtual');
		}
		if (get_row_layout() == 'text-virtual' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'text-virtual');
		}
		if (get_row_layout() == 'slider-virtual' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'virtual-slider');
		}
		if (get_row_layout() == 'programmy_malenkie' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'programmy_malenkie');
		}
		if (get_row_layout() == 'programmy_bolshie' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'programmy_bolshie');
		}
		if (get_row_layout() == 'prepodavateli' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'prepodavateli');
		}
		if (get_row_layout() == 'blok_novostej' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'blok_novostej');
		}
		if (get_row_layout() == 'reward' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'reward');
		}
		if (get_row_layout() == 'blocklink' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'blocklink');
		}
		if (get_row_layout() == 'shapka_s_tekstami' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'shapka_s_tekstami');
		}
		if (get_row_layout() == 'uchebnyj_plan' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'uchebnyj_plan');
		}
		if (get_row_layout() == 'varianty_registracii' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'varianty_registracii');
		}
		if (get_row_layout() == 'tablica_s_opisaniem' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'tablica_s_opisaniem');
		}
		if (get_row_layout() == 'usloviya_oplaty' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'usloviya_oplaty');
		}
		if (get_row_layout() == 'opisanie_s_blokami' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'opisanie_s_blokami');
		}
		if (get_row_layout() == 'tablica_so_sylkami' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'tablica_so_sylkami');
		}
		if (get_row_layout() == 'blok_s_video' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'blok_s_video');
		}
		if (get_row_layout() == 'blok_s_voprosami' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'blok_s_voprosami');
		}
		if (get_row_layout() == 'blok_video_teachers' && !get_sub_field('-')) {
			get_template_part("template-parts/blocks/block-yt-video");
		}
		if (get_row_layout() == 'skidka' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'skidka');
		}
		if (get_row_layout() == 'forma' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'forma');
		}
		if (get_row_layout() == 'persona' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'persona');
		}
		if (get_row_layout() == 'accreditation_block' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'accreditation');
		}
		if (get_row_layout() == 'block_forbes' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'forbes');
		}
		if (get_row_layout() == 'block_for_reviews' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'for-reviews');
		}
		if (get_row_layout() == 'block_with_custom_text' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'custom-text');
		}
		if (get_field('pokazat_blok_faq')) {
			if (get_row_layout() == 'blok_voprosov' && !get_sub_field('-')) {
				get_template_part('template-parts/blocks/block', 'faq');
			}
		}
		if (get_row_layout() == 'nasha_missiya' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'nasha_missiya');
		}
		if (get_row_layout() == 'nashe_videnie' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'nashe_videnie');
		}
		if (get_row_layout() == 'nashi_cennosti' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'nashi_cennosti');
		}
		if (get_row_layout() == 'nasha_filosofiya' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'nasha_filosofiya');
		}
		if (get_row_layout() == 'usloviya_oplaty_nachalo' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'usloviya_oplaty_nachalo');
		}
		if (get_row_layout() == 'tablica' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'tablica');
		}
		if (get_row_layout() == 'tablica_new' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'tablica-new');
		}
		if (get_row_layout() == 'akciya_s_datoy' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'akciya-s-datoy');
		}
		if (get_row_layout() == 'usloviya_oplaty_konec' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'usloviya_oplaty_konec');
		}
		if (get_row_layout() == 'kriterii' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'kriterii');
		}
		if (get_row_layout() == 'opisanie_kursa' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'opisanie_kursa');
		}
		if (get_row_layout() == 'o_programme' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'o_programme');
		}
		if (get_row_layout() == 'raspisanie_nachalo' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'raspisanie_nachalo');
		}
		if (get_row_layout() == 'uchitelya' && !get_sub_field('-')) {
            if ( is_page( 'our-teachers-alexey' ) ) {
                get_template_part('template-parts/blocks/block', 'teachers');
            } else {
                get_template_part('template-parts/blocks/block', 'uchitelya');
            }
		}
		if (get_row_layout() == 'video' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'video');
		}
		if (get_row_layout() == 'blok_po_predmetam' && !get_sub_field('-')) {
			get_template_part('template-parts/blocks/block', 'blok_po_predmetam');
		}
	}  ?>
</div>