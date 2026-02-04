<?php get_header();
    
    ?>

        <main>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mx-auto">
                        <?php 
                        $tickets = new WP_Query(
                            array(
                            'post_type'=>'post',
                            'posts_per_page'=>-1,
                            'orderyby'=>'date',
                            'order'=>'DESC',
                            'date_query' => array(
                                'year' => 2025,
                                'compare' => '=='
                            )
                            )
                        );
                        if ($tickets->have_posts()) { ?>
                            <table id="emendas" class="table table-striped table-hover table-striped-columns">
                            <thead class="table-light">
                                <tr>
                                    <th class="col-1">ID</th>
                                    <th>Objeto</th>
                                    <th>Vereador</th>
                                    <th>Data</th>
                                    <th>Situação</th>
                                    <th class="col-1">Detalhes</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while($tickets->have_posts(  )) { $tickets->the_post();
                                $stClass = get_post_status();
                                $status = get_post_status_object( get_post_status( ) );
                                $sit = get_field('parecer');
                                echo '<tr>';
                                echo '<td>'.get_the_id().'</td>';
                                echo '<td><span title="'.esc_attr(get_the_title()).'">'.wp_trim_words(get_the_title(), 10, '...').'</span></td>';
                                echo '<td>'.get_the_author().'</td>';
                                echo '<td>'.get_the_date().'</td>';
                                if(!empty($sit)) {
                                    echo '<td class="'.$sit['value'].'">'.$sit['label'].'</td>';
                                } else {
                                    echo '<td></td>';
                                }
                                
                                echo '<td><a href="'.get_permalink($post->ID).'" class="btn btn-primary btn-sm">Ver<i class="fa-solid fa-eye"></i></a></td>';
                                echo '</tr>';
                
                            } wp_reset_postdata(); ?> 
                            </tbody>
                        </table>
                    <?php } else {
                        echo 'Ainda não há emendas cadastradas este ano. Você pode verificar as emendas de anos anteriores.<br/>';
                        echo '<a href='.get_permalink(get_page_by_path( 'arquivo' )).'" class="btn btn-success">Exibir todas as emendas</a>'; } ?>
                    </div>
                </div>
            </div>
        </main>

<?php get_footer(); ?>