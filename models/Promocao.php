<?php

final class Promocao
{
    public const PRECO_SQL = 'CASE WHEN v.desconto_percentual > 0 AND v.preco_venda > 0
        THEN GREATEST(0.01, ROUND(v.preco_venda * (100 - v.desconto_percentual) / 100, 2))
        ELSE v.preco_venda END';
}
