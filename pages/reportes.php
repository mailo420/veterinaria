<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

include("../database/conexion.php");

include("../includes/header.php");
include("../includes/sidebar.php");

?>

<div class="contenido">

    <!-- ENCABEZADO -->

    <div class="encabezado">

        <div>

            <h1>Reportes</h1>

            <p>
                Análisis e informes del sistema
            </p>

        </div>

    </div>


    <!-- TARJETAS -->

    <div
        style="
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        ">


        <!-- ========================================= -->
        <!-- REPORTE DE VENTAS -->
        <!-- ========================================= -->

        <div class="card-reporte" style="display: flex; align-items: flex-start; gap: 15px; background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); border: 1px solid #e2e8f0;">

            <div style="background: #f1f5f9; width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: bold; color: #7A1FA2;">
                V
            </div>

            <div class="contenido-reporte" style="flex: 1;">

                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #1e293b;">
                    Reporte de Ventas
                </h3>

                <p style="margin: 0 0 12px 0; font-size: 13px; color: #64748b;">
                    Resumen de ingresos y productos vendidos
                </p>

                <a href="reporte_ventas.php" style="color: #7A1FA2; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    Ver reporte &rarr;
                </a>

            </div>

        </div>


        <!-- ========================================= -->
        <!-- REPORTE DE CLIENTES -->
        <!-- ========================================= -->

        <div class="card-reporte" style="display: flex; align-items: flex-start; gap: 15px; background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); border: 1px solid #e2e8f0;">

            <div style="background: #f1f5f9; width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: bold; color: #7A1FA2;">
                C
            </div>

            <div class="contenido-reporte" style="flex: 1;">

                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #1e293b;">
                    Reporte de Clientes
                </h3>

                <p style="margin: 0 0 12px 0; font-size: 13px; color: #64748b;">
                    Clientes registrados y nuevos clientes
                </p>

                <a href="reporte_clientes.php" style="color: #7A1FA2; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    Ver reporte &rarr;
                </a>

            </div>

        </div>


        <!-- ========================================= -->
        <!-- REPORTE DE INVENTARIO -->
        <!-- ========================================= -->

        <div class="card-reporte" style="display: flex; align-items: flex-start; gap: 15px; background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); border: 1px solid #e2e8f0;">

            <div style="background: #f1f5f9; width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: bold; color: #7A1FA2;">
                I
            </div>

            <div class="contenido-reporte" style="flex: 1;">

                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #1e293b;">
                    Reporte de Inventario
                </h3>

                <p style="margin: 0 0 12px 0; font-size: 13px; color: #64748b;">
                    Existencias y productos con stock bajo
                </p>

                <a href="reporte_inventario.php" style="color: #7A1FA2; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    Ver reporte &rarr;
                </a>

            </div>

        </div>


        <!-- ========================================= -->
        <!-- REPORTE DE BAÑOS SPA -->
        <!-- ========================================= -->

        <div class="card-reporte" style="display: flex; align-items: flex-start; gap: 15px; background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); border: 1px solid #e2e8f0;">

            <div style="background: #f1f5f9; width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: bold; color: #7A1FA2;">
                B
            </div>

            <div class="contenido-reporte" style="flex: 1;">

                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #1e293b;">
                    Reporte de Baños SPA
                </h3>

                <p style="margin: 0 0 12px 0; font-size: 13px; color: #64748b;">
                    Baños realizados, servicios y citas de SPA
                </p>

                <a href="reporte_banos.php" style="color: #7A1FA2; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    Ver reporte &rarr;
                </a>

            </div>

        </div>

        <!-- ========================================= -->
        <!-- REPORTE DE MASCOTAS -->
        <!-- ========================================= -->

        <div class="card-reporte" style="display: flex; align-items: flex-start; gap: 15px; background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); border: 1px solid #e2e8f0;">

            <div style="background: #f1f5f9; width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: bold; color: #7A1FA2;">
                M
            </div>

            <div class="contenido-reporte" style="flex: 1;">

                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #1e293b;">
                    Reporte de Mascotas
                </h3>

                <p style="margin: 0 0 12px 0; font-size: 13px; color: #64748b;">
                    Estadísticas por especie y raza
                </p>

                <a href="reporte_mascotas.php" style="color: #7A1FA2; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    Ver reporte &rarr;
                </a>

            </div>

        </div>


        <!-- ========================================= -->
        <!-- REPORTE DE SERVICIOS -->
        <!-- ========================================= -->

        <div class="card-reporte" style="display: flex; align-items: flex-start; gap: 15px; background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); border: 1px solid #e2e8f0;">

            <div style="background: #f1f5f9; width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: bold; color: #7A1FA2;">
                S
            </div>

            <div class="contenido-reporte" style="flex: 1;">

                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #1e293b;">
                    Reporte de Servicios
                </h3>

                <p style="margin: 0 0 12px 0; font-size: 13px; color: #64748b;">
                    Consultas y servicios veterinarios
                </p>

                <a href="reporte_consultas.php" style="color: #7A1FA2; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    Ver reporte &rarr;
                </a>

            </div>

        </div>


        <!-- ========================================= -->
        <!-- REPORTE FINANCIERO -->
        <!-- ========================================= -->

        <div class="card-reporte" style="display: flex; align-items: flex-start; gap: 15px; background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); border: 1px solid #e2e8f0;">

            <div style="background: #f1f5f9; width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-weight: bold; color: #7A1FA2;">
                F
            </div>

            <div class="contenido-reporte" style="flex: 1;">

                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #1e293b;">
                    Reporte Financiero
                </h3>

                <p style="margin: 0 0 12px 0; font-size: 13px; color: #64748b;">
                    Balance general del período
                </p>

                <a href="reporte_financiero.php" style="color: #7A1FA2; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    Ver reporte &rarr;
                </a>

            </div>

        </div>

    </div>


    <!-- ========================================= -->
    <!-- ACCESO RÁPIDO -->
    <!-- ========================================= -->

    <div
        class="card-form"
        style="margin-top:25px;">

        <h2>
            Accesos rápidos
        </h2>

        <p style="color:#6b7280;">
            Genera rápidamente los reportes más utilizados.
        </p>


        <div
            style="
                display:flex;
                flex-wrap:wrap;
                gap:10px;
                margin-top:15px;
            ">

            <a
                href="reporte_ventas.php?periodo=hoy"
                class="btn-nuevo">
                Ventas de hoy
            </a>


            <a
                href="reporte_ventas.php?periodo=semana"
                class="btn-nuevo">
                Ventas de esta semana
            </a>


            <a
                href="reporte_ventas.php?periodo=mes"
                class="btn-nuevo">
                Ventas de este mes
            </a>


            <a
                href="reporte_inventario.php?stock=bajo"
                class="btn-cancelar">
                Inventario bajo
            </a>

            <a
                href="reporte_banos.php?periodo=hoy"
                class="btn-nuevo">
                Baños de hoy
            </a>

            <a
                href="reporte_banos.php?periodo=semana"
                class="btn-nuevo">
                Baños de esta semana
            </a>

        </div>

    </div>

</div>


