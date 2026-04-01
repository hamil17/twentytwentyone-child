<?php

function shortcode_buscador_campus() {

    $tipos = get_terms(array(
        'taxonomy' => 'tipo',
        'hide_empty' => false,
    ));

    $modalidades = get_terms(array(
        'taxonomy' => 'modalidad_tax',
        'hide_empty' => false,
    ));

	ob_start();

    $objeto = get_queried_object();
    $campus = $objeto->post_name;

    ?>
    <div class="full-searcher">
        <div class="searcher searcher-campus">
            <form method="get" class="form-buscador" action="<?php echo home_url('/'); ?>" id="form-buscador">

                <input type="text" class="field" name="s" autocomplete="off" placeholder="Quiero estudiar..." aria-label="Quiero estudiar..." value="">

                <select name="tipo" class="select-tipo" aria-label="Tipo">
                    <option value="">Tipo</option>
                    <?php foreach ($tipos as $tipo){ ?>
                        <option value="<?php echo esc_attr($tipo->slug); ?>"><?php echo esc_html($tipo->name); ?></option>
                    <?php } ?>
                </select>
                
                <select name="modalidad" class="select-modalidad" aria-label="Modalidad">
                    <option value="">Modalidad</option>
                    <?php foreach ($modalidades as $modalidad){ ?>
                        <option value="<?php echo esc_attr($modalidad->slug); ?>"><?php echo esc_html($modalidad->name); ?></option>
                    <?php } ?>
                </select>

                <div class="searcher__submit">
                    <button type="submit" value="Submit" style="background-color:#005d82;">
                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14.8941 13.6892C14.7875 13.5898 14.6464 13.5357 14.5007 13.5383C14.355 13.5409 14.2159 13.5999 14.1129 13.703C14.0098 13.806 13.9508 13.9451 13.9482 14.0908C13.9456 14.2365 13.9997 14.3775 14.0991 14.4842L14.8941 13.6892ZM16.7241 17.1092C16.8307 17.2085 16.9717 17.2626 17.1175 17.2601C17.2632 17.2575 17.4022 17.1984 17.5053 17.0954C17.6084 16.9923 17.6674 16.8533 17.67 16.7076C17.6725 16.5618 17.6184 16.4208 17.5191 16.3142L16.7241 17.1092ZM16.9341 8.83667C16.9341 7.82713 16.7352 6.82748 16.3489 5.89479C15.9626 4.9621 15.3963 4.11464 14.6825 3.40079C13.9686 2.68694 13.1212 2.12068 12.1885 1.73435C11.2558 1.34801 10.2561 1.14917 9.24658 1.14917V2.27417C10.9871 2.27417 12.6563 2.96557 13.887 4.19628C15.1177 5.42699 15.8091 7.09619 15.8091 8.83667H16.9341ZM9.24658 1.14917C7.20773 1.14917 5.25238 1.9591 3.8107 3.40079C2.36901 4.84247 1.55908 6.79782 1.55908 8.83667H2.68408C2.68408 7.09619 3.37549 5.42699 4.60619 4.19628C5.8369 2.96557 7.5061 2.27417 9.24658 2.27417V1.14917ZM1.55908 8.83667C1.55908 10.8755 2.36901 12.8309 3.8107 14.2726C5.25238 15.7142 7.20773 16.5242 9.24658 16.5242V15.3992C7.5061 15.3992 5.8369 14.7078 4.60619 13.4771C3.37549 12.2464 2.68408 10.5772 2.68408 8.83667H1.55908ZM9.24658 16.5242C11.2854 16.5242 13.2408 15.7142 14.6825 14.2726C16.1242 12.8309 16.9341 10.8755 16.9341 8.83667H15.8091C15.8091 10.5772 15.1177 12.2464 13.887 13.4771C12.6563 14.7078 10.9871 15.3992 9.24658 15.3992V16.5242ZM14.0991 14.4842L16.7241 17.1092L17.5191 16.3142L14.8941 13.6892L14.0991 14.4842Z" fill="white"/>
                        </svg>
                    </button>
                </div>
                
                <input type="hidden" name="campus" value="<?php echo $campus; ?>">
                
                <input type="hidden" name="tipo-buscador" value="buscador-campus">

            </form>
        </div>
        <div class="searcher__resultados-predictivos"></div>
    </div>
    <?php
    $output = ob_get_clean(); 
    return $output;
}
add_shortcode('buscador-campus', 'shortcode_buscador_campus');