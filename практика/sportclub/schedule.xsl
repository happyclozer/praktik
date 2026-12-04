<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output method="html" encoding="UTF-8" indent="yes"/>

    <xsl:template match="/">
        <table class="schedule-table">
            <thead>
                <tr>
                    <th>Секция</th>
                    <th>День</th>
                    <th>Время</th>
                    <th>Тренер</th>
                    <th>Место</th>
                </tr>
            </thead>
            <tbody>
                <xsl:for-each select="schedule/lesson">
                    <tr>
                        <td><xsl:value-of select="section"/></td>
                        <td><xsl:value-of select="day"/></td>
                        <td><xsl:value-of select="time"/></td>
                        <td><xsl:value-of select="coach"/></td>
                        <td><xsl:value-of select="place"/></td>
                    </tr>
                </xsl:for-each>
            </tbody>
        </table>
    </xsl:template>
</xsl:stylesheet>